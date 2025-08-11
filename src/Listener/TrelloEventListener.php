<?php

namespace App\Listener;

use App\Entity\ServiceRequest;
use App\Event\ServiceRequestEvent;
use App\Service\BexioService;
use App\Service\TrelloService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

readonly class TrelloEventListener
{
    public function __construct(private TrelloService $trello,
                                private LoggerInterface $logger)
    {
    }

    #[AsEventListener(event: 'request.accepted')]
    public function onRequestAccepted(ServiceRequestEvent $event): void
    {
        try {
            $this->logger->info('Creating a Trello card for request ' . $event->getRequest()->getTnr());
            $this->trello->create($event->getRequest());
        } catch (\Exception $e) {
            $this->logger->error('Unable to create the card: ' . $e->getMessage());
        }
    }
}