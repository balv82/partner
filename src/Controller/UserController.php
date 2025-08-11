<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;

class UserController extends AbstractController
{
    #[Route('/api/users/me', name: 'api_users_me')]
    public function index(#[CurrentUser] User $user): Response
    {
        return $this->json($user, Response::HTTP_OK, [], ['groups' => ['user:read']]);
    }
    #[Route('/api/users/me/ack', name: 'api_users_ack')]
    public function acknowledge(#[CurrentUser] User $user, EntityManagerInterface $entityManager): Response
    {
        $user->setLastAckTime(new \DateTimeImmutable());
        $entityManager->flush();
        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
