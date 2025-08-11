<?php

namespace App\Listener;

use App\Entity\ServiceRequest;
use App\Entity\User;
use App\Event\ServiceRequestEvent;
use App\Repository\UserRepository;
use App\Service\BexioService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ServiceRequestEventListener
{
    public function __construct(private readonly Security $security,
                                private readonly LoggerInterface $logger,
                                private readonly UserRepository $repository,
                                private readonly MailerInterface $mailer)
    {
    }

    private function getSupportReceiver(): ?User
    {
        return $this->repository->findSupportUser();
    }

    #[AsEventListener(event: 'request.created')]
    public function onRequestCreated(ServiceRequestEvent $event): void
    {
        $receiver = $this->getSupportReceiver();
        $requestor = $this->getRequestorName($event->getRequest()->getRequestor());
        $title = $requestor . ' a créé une nouvelle demande ' . $event->getRequest()->getTnr();
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title,'request.created');
    }

    #[AsEventListener(event: 'request.submitted')]
    public function onRequestSubmitted(ServiceRequestEvent $event): void
    {
        $receiver = $this->getSupportReceiver();
        $title = 'Validation requise pour la demande ' .$event->getRequest()->getTnr();
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.submitted');
    }

    #[AsEventListener(event: 'request.cancelled')]
    public function onRequestCancelled(ServiceRequestEvent $event): void
    {
        $receiver = $this->getSupportReceiver();
        $requestor = $this->getRequestorName($event->getRequest()->getRequestor());
        $title = $requestor . ' a annulé la demande ' . $event->getRequest()->getTnr();
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.cancelled');
    }

    #[AsEventListener(event: 'request.quoted')]
    public function onRequestQuoted(ServiceRequestEvent $event): void
    {
        $receiver = $event->getRequest()->getRequestor();
        $title = 'La demande ' . $event->getRequest()->getTnr() . ' a été soumise pour acceptation';
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title,'request.quoted');
    }

    #[AsEventListener(event: 'request.accepted')]
    public function onRequestAccepted(ServiceRequestEvent $event): void
    {
        $receiver = $this->getSupportReceiver();
        $requestor = $this->getRequestorName($event->getRequest()->getRequestor());
        $title = $requestor . ' a accepté l\'offre ' . $event->getRequest()->getTnr();
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.accepted');
    }

    #[AsEventListener(event: 'request.refused')]
    public function onRequestRefused(ServiceRequestEvent $event): void
    {
        $receiver = $this->getSupportReceiver();
        $requestor = $this->getRequestorName($event->getRequest()->getRequestor());
        $title = $requestor . ' a décliné l\'offre ' . $event->getRequest()->getTnr();
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.refused');
    }

    #[AsEventListener(event: 'request.resetted')]
    public function onRequestResetted(ServiceRequestEvent $event): void
    {
        $receiver = $this->getSupportReceiver();
        $requestor = $this->getRequestorName($event->getRequest()->getRequestor());
        $title = $requestor . ' a réinitialisé la demande ' . $event->getRequest()->getTnr();
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.resetted');
    }

    #[AsEventListener(event: 'request.started')]
    public function onRequestStarted(ServiceRequestEvent $event): void
    {
        $receiver = $event->getRequest()->getRequestor();
        $title = 'Votre demande ' . $event->getRequest()->getTnr() . ' a été prise en charge par l\'équipe !';
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.started');
    }


    #[AsEventListener(event: 'request.finished')]
    public function onRequestFinished(ServiceRequestEvent $event): void
    {
        $receiver = $event->getRequest()->getRequestor();
        $title = 'Le travail sur votre demande ' . $event->getRequest()->getTnr() . ' est désormais terminé !';
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.terminated');
    }


    #[AsEventListener(event: 'request.archived')]
    public function onRequestArchived(ServiceRequestEvent $event): void
    {
        $user = $this->security->getUser();
        $receiver = $event->getRequest()->getRequestor();
        $title = 'La demande ' . $event->getRequest()->getTnr() . ' a été archivée !';
        $this->sendRequestNotificationTo($receiver, $event->getRequest(), $title, 'request.archived');
    }

    private function sendRequestNotificationTo(User $user, ServiceRequest $request, string $title, string $template): void
    {
        $this->logger->info($title);
        $email = (new TemplatedEmail())
            ->sender('noreply@securemind.ch')
            ->to($user->getEmail())
            ->subject('[SM Partner Portal] ' . $title)
            ->htmlTemplate('email/' . $template . '.html.twig')
            ->context([
                'user' => $this->security->getUser()->getDisplayName(),
                'requestor' => $request->getRequestor()->getDisplayName(),
                'request' => $request,
                'request_url' => 'https://partner.securemind.ch/requests/' . $request->getId()
            ]);
        $this->mailer->send($email);
    }

    private function getRequestorName(?User $requestor): string
    {
        if ($requestor && $requestor->getDisplayName()) {
            return $requestor->getDisplayName();
        }
        return 'Le partenaire';
    }
}