<?php

namespace App\Workflow;

use App\Entity\ServiceRequest;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class RequestWorkflowTransition
{
    const ALLOW_ALL = 0;
    const ALLOW_SUPPORT = 1;
    const ALLOW_PARTNER = 2;

    private int $prevState;
    private int $nextState;
    private string $transition;
    private int $allow;
    private string $event;

    public function __construct(int $prevState, string $transition, int $nextState, int $allow, string $event)
    {
        $this->prevState = $prevState;
        $this->transition = $transition;
        $this->nextState = $nextState;
        $this->allow = $allow;
        $this->event = $event;
    }

    public static function create(int $prevState, string $transition, int $nextState, int $allow, string $event): self
    {
        return new self($prevState, $transition, $nextState, $allow, $event);
    }

    /**
     * @return int
     */
    public function getPrevState(): int
    {
        return $this->prevState;
    }

    /**
     * @return int
     */
    public function getNextState(): int
    {
        return $this->nextState;
    }

    /**
     * @return string
     */
    public function getTransition(): string
    {
        return $this->transition;
    }

    /**
     * @return int
     */
    public function getAllow(): int
    {
        return $this->allow;
    }

    /**
     * @return string
     */
    public function getEvent(): string
    {
        return $this->event;
    }

    public function match(int $state, ?string $transition = null): bool
    {
        if ($this->prevState !== $state) {
            return false;
        }
        if ($transition && $this->transition !== $transition) {
            return false;
        }
        return true;
    }

    public function allowed(bool $partner): bool
    {
        return ($this->allow === RequestWorkflow::ALLOW_ALL ||
            ($this->allow === RequestWorkflow::ALLOW_SUPPORT && !$partner) ||
            ($this->allow === RequestWorkflow::ALLOW_PARTNER && $partner));
    }
    public function check(bool $partner): void
    {
        if ($this->allow === RequestWorkflow::ALLOW_SUPPORT && $partner) {
            throw new AccessDeniedHttpException('Action authorized for support team only');
        }
        if ($this->allow === RequestWorkflow::ALLOW_PARTNER && !$partner) {
            throw new AccessDeniedHttpException('Action authorized for partners only');
        }
    }
}