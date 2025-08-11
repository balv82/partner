<?php

namespace App\Workflow;

use App\Entity\ServiceRequest;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class RequestWorkflow
{
    const ALLOW_ALL = 0;
    const ALLOW_SUPPORT = 1;
    const ALLOW_PARTNER = 2;

    private RequestWorkflowTransitions $transitions;

    public function __construct(private readonly int $state)
    {
        $this->transitions = new RequestWorkflowTransitions();
    }

    public function transition(string $name): ?RequestWorkflowTransition
    {
        return $this->transitions->find($this->state, $name);
    }

    public function transitions(bool $partner): array
    {
        $results = [];

        foreach($this->transitions->match($this->state) as $transition) {
            if ($transition->allowed($partner)) {
                $results[] = $transition->getTransition();
            }
        };

        return $results;
    }
}