<?php

namespace App\Listener;

use App\Entity\ServiceRequest;
use App\Entity\User;
use App\Event\ServiceRequestEvent;
use App\Handler\RequestHandler;
use App\Repository\RequestRepository;
use App\Repository\UserRepository;
use App\Service\BexioService;
use App\Util\BexioQuoteCreator;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

readonly class BexioEventListener
{
    public function __construct(private BexioService           $bexio,
                                private EntityManagerInterface $entityManager,
                                private LoggerInterface        $logger)
    {
    }

    #[AsEventListener(event: 'request.quoted')]
    public function onRequestQuoted(ServiceRequestEvent $event): void
    {
        try {
            $this->createBexioQuote($event->getRequest());
        } catch (\Exception $e) {
            $this->logger->error('Unable to create the quote: ' . $e->getMessage());
        }
    }

    #[AsEventListener(event: 'request.cancelled')]
    public function onRequestCancelled(ServiceRequestEvent $event): void
    {
        try {
            if ($event->getRequest()->getQuoteId()) {
                $this->bexio->markQuoteAsDeclined($event->getRequest()->getQuoteId());
            }
        } catch (\Exception $e) {
            $this->logger->error('Unable to cancel the quote: ' . $e->getMessage());
        }
    }

    #[AsEventListener(event: 'request.refused')]
    public function onRequestRefused(ServiceRequestEvent $event): void
    {
        try {
            if ($event->getRequest()->getQuoteId()) {
                $this->bexio->markQuoteAsDeclined($event->getRequest()->getQuoteId());
            }
        } catch (\Exception $e) {
            $this->logger->error('Unable to refuse the quote: ' . $e->getMessage());
        }
    }

    #[AsEventListener(event: 'request.accepted')]
    public function onRequestAccepted(ServiceRequestEvent $event): void
    {
        try {
            if ($event->getRequest()->getQuoteId()) {
                $this->bexio->markQuoteAsAccepted($event->getRequest()->getQuoteId());
                $this->bexio->markQuoteAsSent($event->getRequest()->getQuoteId());
            }
        } catch (\Exception $e) {
            $this->logger->error('Unable to accept the quote: ' . $e->getMessage());
        }
    }

    #[AsEventListener(event: 'request.finished')]
    public function onRequestFinished(ServiceRequestEvent $event): void
    {
        try {
            if ($event->getRequest()->getQuoteId()) {
                $id = $this->bexio->createInvoice($event->getRequest()->getQuoteId());
                $event->getRequest()->setInvoiceId($id);
                $this->entityManager->flush();
            }
        } catch (\Exception $e) {
            $this->logger->error('Unable to promote  quote: ' . $e->getMessage());
        }
    }

    private function createBexioQuote(ServiceRequest $request): void
    {
        $this->deletePreviousQuoteIfNeeded($request);
        $qid = $this->bexio->createQuote($request);
        $this->bexio->issueQuote($qid);
        $request->setQuoteId($qid);
        $this->entityManager->flush();

    }

    private function deletePreviousQuoteIfNeeded(ServiceRequest $request): void
    {
        if ($request->getQuoteId() !== null) {
            try {
                $this->bexio->revertQuote($request->getQuoteId());
                $this->bexio->deleteQuote($request->getQuoteId());
            } catch (\Exception $e) {
                $this->logger->error('Unable to delete the quote: ' . $e->getMessage());
            }
        }
    }
//
//    #[AsEventListener(event: 'prorata.updated')]
//    public function onProrataUpdated(ServiceRequestEvent $event): void
//    {
//        $this->updateQuote($event->getRequest());
//    }
//
//
//    #[AsEventListener(event: 'request.submitted')]
//    public function onRequestSubmitted(ServiceRequestEvent $event): void
//    {
//        // the first time the request is submitted, the bexio link is created
//        $this->updateQuote($event->getRequest());
//    }
//
//    #[AsEventListener(event: 'request.quoted')]
//    public function onRequestQuoted(ServiceRequestEvent $event): void
//    {
//        $quoteId = abs($event->getRequest()->getQuoteId());
//        $event->getRequest()->setQuoteId($quoteId);
//        $this->entityManager->flush();
//
//        try {
//            $this->bexio->issueQuote($quoteId);
//            $this->bexio->markQuoteAsSent($quoteId);
//        } catch (\Exception $e) {
//            $this->logger->error('Cannot update the quote: ' . $e->getMessage());
//        }
//    }
//
//    #[AsEventListener(event: 'request.accepted')]
//    public function onRequestAccepted(ServiceRequestEvent $event): void
//    {
//        // mark as accepted
//        $quoteId = abs($event->getRequest()->getQuoteId());
//        $this->bexio->markQuoteAsAccepted($quoteId);
//    }
//
//    #[AsEventListener(event: 'request.refused')]
//    public function onRequestRefused(ServiceRequestEvent $event): void
//    {
//        $quoteId = abs($event->getRequest()->getQuoteId());
//        $this->bexio->markQuoteAsDeclined($quoteId);
//    }
//
//    #[AsEventListener(event: 'request.rejected')]
//    public function onRequestRejected(ServiceRequestEvent $event): void
//    {
//        // mark as cancelled
//        $quoteId = abs($event->getRequest()->getQuoteId());
//        $this->bexio->markQuoteAsDeclined($quoteId);
//    }
//
//    #[AsEventListener(event: 'request.started')]
//    public function onRequestStarted(ServiceRequestEvent $event): void
//    {
//        // change to invoice
//        $quoteId = abs($event->getRequest()->getQuoteId());
//        $invoiceId = $this->bexio->quoteToInvoice($quoteId);
//        $event->getRequest()->setInvoiceId($invoiceId);
//    }
//
//    #[AsEventListener(event: 'request.terminated')]
//    public function onRequestTerminated(ServiceRequestEvent $event): void
//    {
//        $data = BexioQuoteCreator::create($event->getRequest())
//            ->build()
//            ->json();
//        $this->createNewQuote();
//    }
//
//    private function deleteExistingQuote(ServiceRequest $request)
//    {
//        try {
//            if ($request->getQuoteId() !== null) {
//                $this->bexio->deleteQuote(abs($request->getQuoteId()));
//                $request->setQuoteId(null);
//            }
//        } catch (\Exception $e) {
//            $this->logger->alert('Cannot delete quote: ' . $e->getMessage());
//            $request->setQuoteId(null);
//        }
//    }
//
//    private function createNewQuote(ServiceRequest $request)
//    {
//        try {
//            $id = $this->bexio->createQuote($request);
//            $request->setQuoteId(-$id); // - in front to prevent it from showing up
//            $this->entityManager->flush();
//        } catch (\Exception $e) {
//            $this->logger->alert('Cannot create new quote: ' . $e->getMessage());
//        }
//    }
//
//    private function updateQuote(ServiceRequest $request)
//    {
//        $this->logger->info('UPDATING THE QUOTE FOR REQUEST ' . $request->getTnr());
//        $this->deleteExistingQuote($request);
//        $this->createNewQuote($request);
//    }
}