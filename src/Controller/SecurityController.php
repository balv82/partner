<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Endroid\QrCode\Builder\Builder;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    /*
    public function __construct(private readonly EntityManagerInterface $entityManager,
                                private readonly UserPasswordHasherInterface $hasher)
    {

    }
    #[Route(path: '/api/login', name: 'app_login', methods: ['POST'])]
    public function login(#[CurrentUser] User $user): Response
    {
        return $this->json([
            'username' => $user->getEmail(),
            'roles' => $user->getRoles()
        ]);
    }

    #[Route(path: '/api/password', name: 'app_password', methods: ['POST'])]
    public function change(#[CurrentUser] User $user, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        $password1 = $data['password1'] ?? '';
        $password2 = $data['password2'] ?? '';

        $this->checkThatPasswordIsCorrect($password1);
        $this->checkThatPasswordIsStrong($password1);
        $this->checkThatPasswordsMatch($password1, $password2);

        $user->setPassword($this->hasher->hashPassword($user, $password1));
        $user->setChangePassword(false);
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $this->json([
            'success' => true
        ]);
    }

    #[Route(path: '/api/logout', name: 'app_logout', methods: ['GET'])]
    public function logout(Security $security): Response
    {
        $security->logout(false);
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private function checkThatPasswordIsCorrect($password)
    {
        if (strlen($password) < 8 || strlen($password) >= 32) {
            throw new BadRequestHttpException('Le mot de passe doit contenir de 8 à 32 caractères !');
        }
    }
    private function checkThatPasswordIsStrong(string $password)
    {
        if (!preg_match('@[0-9]@', $password)) {
            throw new BadRequestHttpException("Le mot de passe doit inclure au moins un chiffre!");
        }

        if (!preg_match('@[a-z]@', $password)) {
            throw new BadRequestHttpException("Le mot de passe doit contenir au moins une minuscule !");
        }

        if (!preg_match('@[A-Z]@', $password)) {
            throw new BadRequestHttpException("Le mot de passe doit contenir au moins une majuscule");
        }

        if (!preg_match('@[#_+\-$%&!]@', $password)) {
            throw new BadRequestHttpException("Le mot de passe doit contenir au moins un caractère spécial");
        }
    }

    private function checkThatPasswordsMatch($password1, $password2)
    {
        if (0 !== strncmp($password1, $password2, 32)) {
            throw new BadRequestHttpException('Les mots de passe ne correspondent pas !');
        }
    }*/

    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
    }

    #[Route("/api/authentication/2fa/enable", name: "app_2fa_enable", methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function enable2faAction(#[CurrentUser] User $user, TotpAuthenticatorInterface $totpAuthenticator, EntityManagerInterface $entityManager)
    {

        if ($user->isTotpAuthenticationEnabled() && $user->getTotpSecret()) {
            throw new \HttpInvalidParamException('2FA is already configured');
        }
        $user->setTotpSecret($totpAuthenticator->generateSecret());
        $entityManager->flush();
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route("/api/authentication/2fa/disable", name: "app_2fa_disable", methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function disable2faAction(#[CurrentUser] User $user, TotpAuthenticatorInterface $totpAuthenticator, EntityManagerInterface $entityManager)
    {

        if (!$user->isTotpAuthenticationEnabled() || !$user->getTotpSecret()) {
            throw new \HttpInvalidParamException('2FA is not configured');
        }
        $user->setTotpSecret(null);
        $user->setTotpEnabled(false);
        $entityManager->flush();
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route("/api/authentication/2fa/confirm", name: "app_2fa_confirm", methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function confirm2faAction(#[CurrentUser] User $user, Request $request, TotpAuthenticatorInterface $totpAuthenticator, EntityManagerInterface $entityManager)
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['code']) || !$totpAuthenticator->checkCode($user, $data['code'])) {
            return $this->json(['success' => $totpAuthenticator->checkCode($user, $data['code']), 'code' => $data['code'], 'message' => 'Le code est erroné !'], Response::HTTP_FORBIDDEN);
        }
        $this->checkThatTotpIsProperlyConfigured($user);
        $user->setTotpEnabled(true);
        $entityManager->flush();
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route("/api/authentication/2fa/qr-code", name: "app_2fa_qrcode")]
    #[IsGranted('ROLE_USER')]
    public function get2faCodeAction(#[CurrentUser] User $user, TotpAuthenticatorInterface $totpAuthenticator)
    {
        if (!$user->getTotpSecret()) {
            throw new AccessDeniedHttpException('Invalid secret value !');
        }
        $content = $totpAuthenticator->getQRContent($user);
        $result = Builder::create()->data($content)->build();
        return new Response($result->getString(), Response::HTTP_OK, ['Content-Type' => 'image/png']);
    }

    private function checkThatTotpIsProperlyConfigured(User $user): void
    {
        if (!$user->getTotpSecret()) {
            throw new AccessDeniedHttpException('Invalid secret value !');
        }
    }
}
