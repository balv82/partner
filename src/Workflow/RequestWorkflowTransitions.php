<?php

namespace App\Workflow;

use App\Entity\ServiceRequest;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class RequestWorkflowTransitions
{
    private array $transitions = [];

    public function __construct()
    {
        $this->transitions = [
            new RequestWorkflowTransition(ServiceRequest::STATUS_DRAFT, 'submit', ServiceRequest::STATUS_AWAITING_QUOTE, RequestWorkflow::ALLOW_PARTNER, 'request.submitted'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_DRAFT, 'cancel', ServiceRequest::STATUS_CANCELLED, RequestWorkflow::ALLOW_ALL, 'request.cancelled'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_AWAITING_QUOTE, 'quote', ServiceRequest::STATUS_QUOTED, RequestWorkflow::ALLOW_SUPPORT, 'request.quoted'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_AWAITING_QUOTE, 'cancel', ServiceRequest::STATUS_CANCELLED, RequestWorkflow::ALLOW_ALL, 'request.cancelled'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_QUOTED, 'modify', ServiceRequest::STATUS_DRAFT, RequestWorkflow::ALLOW_PARTNER, 'request.resetted'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_QUOTED, 'accept', ServiceRequest::STATUS_READY, RequestWorkflow::ALLOW_PARTNER, 'request.accepted'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_QUOTED, 'refuse', ServiceRequest::STATUS_AWAITING_QUOTE, RequestWorkflow::ALLOW_PARTNER, 'request.refused'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_QUOTED, 'reject', ServiceRequest::STATUS_CANCELLED, RequestWorkflow::ALLOW_ALL, 'request.cancelled'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_READY, 'modify', ServiceRequest::STATUS_DRAFT, RequestWorkflow::ALLOW_PARTNER, 'request.resetted'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_READY, 'start', ServiceRequest::STATUS_STARTED, RequestWorkflow::ALLOW_SUPPORT, 'request.started'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_READY, 'cancel', ServiceRequest::STATUS_CANCELLED, RequestWorkflow::ALLOW_ALL, 'request.cancelled'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_STARTED, 'terminate', ServiceRequest::STATUS_FINISHED, RequestWorkflow::ALLOW_SUPPORT, 'request.finished'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_STARTED, 'cancel', ServiceRequest::STATUS_CANCELLED, RequestWorkflow::ALLOW_ALL, 'request.cancelled'),
            new RequestWorkflowTransition(ServiceRequest::STATUS_FINISHED, 'archive', ServiceRequest::STATUS_ARCHIVED, RequestWorkflow::ALLOW_ALL, 'request.archived'),
        ];
    }

    public function match(int $state): array
    {
        return array_filter($this->transitions, function($transition) use ($state) {
           return $transition->match($state);
        });
    }

    public function find(int $state, string $name): ?RequestWorkflowTransition
    {
        foreach ($this->transitions as $transition) {
            if ($transition->match($state, $name)) {
                return $transition;
            }
        }
        return null;
    }
}