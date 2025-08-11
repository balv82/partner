<?php

namespace App\Event;

use App\Entity\ServiceRequest;
use Symfony\Contracts\EventDispatcher\Event;

class ServiceRequestEvent extends Event
{
    const EVENT_CREATED = 'request.created';
    const EVENT_SUBMITTED = 'request.submitted';
    const EVENT_QUOTED = 'request.quoted';
    const EVENT_ACCEPTED = 'request.accepted';
    const EVENT_REFUSED = 'request.refused';
    const EVENT_REJECTED = 'request.rejected';
    const EVENT_STARTED = 'request.started';
    const EVENT_TERMINATED = 'request.terminated';
    const EVENT_ARCHIVED = 'request.archived';

    private ServiceRequest $request;
    private ?int $oldStatus;
    private ?int $newStatus;

    public function __construct(ServiceRequest $request)
    {
        $this->request = $request;
    }

    public function getRequest(): ServiceRequest
    {
        return $this->request;
    }

    public static function create(ServiceRequest $request): ServiceRequestEvent {
        return new ServiceRequestEvent($request);
    }

    public static function statusToString(int $status): string {
        return match ($status) {
            1 => self::EVENT_SUBMITTED,
            2 => self::EVENT_QUOTED,
            3 => self::EVENT_ACCEPTED,
            4 => self::EVENT_REJECTED,
            5 => self::EVENT_STARTED,
            6 => self::EVENT_TERMINATED,
            7 => self::EVENT_ARCHIVED,
            default => self::EVENT_CREATED,
        };
    }

    /**
     * @return int|null
     */
    public function getOldStatus(): ?int
    {
        return $this->oldStatus;
    }

    /**
     * @param int|null $oldStatus
     */
    public function setOldStatus(?int $oldStatus): ServiceRequestEvent
    {
        $this->oldStatus = $oldStatus;
        return $this;
    }

    /**
     * @return int|null
     */
    public function getNewStatus(): ?int
    {
        return $this->newStatus;
    }

    /**
     * @param int|null $newStatus
     */
    public function setNewStatus(?int $newStatus): ServiceRequestEvent
    {
        $this->newStatus = $newStatus;
        return $this;
    }
}