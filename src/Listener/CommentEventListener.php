<?php

namespace App\Listener;

use App\Entity\ServiceRequest;
use App\Entity\User;
use App\Event\CommentEvent;
use App\Event\ServiceRequestEvent;
use App\Repository\UserRepository;
use App\Service\BexioService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

readonly class CommentEventListener
{
    public function __construct(private readonly MailerInterface $mailer)
    {
    }

    #[AsEventListener(event: 'comment.new')]
    public function onNewComment(CommentEvent $event): void
    {
        $request = $event->getComment()->getRequest();
        $author = $event->getComment()->getAuthor();
        $requestor = $this->getRequestorName($author);
        $title = $requestor . ' vient de publier un nouveau commentaire sur la demande ' . $request->getTnr();

        $recipients = [];

        if ($this->isSupportUser($author)) {
            $recipients[] = $request->getRequestor()->getEmail();
            if ($author->getEmail() !== 'info@securemind.ch') {
                $recipients[] = 'info@securemind.ch';
            }
        } else {
            $recipients[] = 'info@securemind.ch';
        }
        $this->sendRequestNotificationTo($author, $recipients, $request, $title,'comment.new');
    }

    private function sendRequestNotificationTo(User $user, array $recipients, ServiceRequest $request, string $title, string $template): void
    {
        $email = (new TemplatedEmail())
            ->sender('noreply@securemind.ch')
            ->to(...Address::createArray($recipients))
            ->subject('[SM Partner Portal] ' . $title)
            ->htmlTemplate('email/' . $template . '.html.twig')
            ->context([
                'user' => $user->getDisplayName(),
                'request_url' => 'https://partner.securemind.ch/requests/' . $request->getId(),
                'request' => $request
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

    private function isSupportUser(User $user): bool
    {
        return $user->getCompany() && str_contains(strtolower($user->getEmail()), 'securemind');
    }
}