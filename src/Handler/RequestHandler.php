<?php

namespace App\Handler;

use App\DTO\ServiceRequestInput;
use App\Entity\Customer;
use App\Entity\ServiceRequest;
use App\Entity\User;
use App\Event\ServiceRequestEvent;
use App\Repository\RequestRepository;
use App\Util\CodeGenerator;
use App\Workflow\RequestWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RequestHandler
{
    public function __construct(private readonly Security $security,
                                private readonly EntityManagerInterface $entityManager,
                                private readonly RequestRepository $repository,
                                private readonly EventDispatcherInterface $dispatcher)
    {
    }

    public function listRequests(?User $user = null): array
    {
        if ($user) {
            return $this->repository->findAllByRequestor($user);
        }
        return $this->repository->findAllCreated();
    }

    public function createRequest(Customer $customer, ServiceRequestInput $input): ServiceRequest
    {
        $request = new ServiceRequest();
        $request->setRequestor($this->security->getUser());
        $request->setStatus(0);
        $request->setCreatedAt(new \DateTimeImmutable());
        $request->setTitle($input->getTitle());
        $request->setTnr(CodeGenerator::generate2(3, 3));
        $request->setCustomer($customer);
        $request->setRemark($input->getRemarks());

        $this->repository->save($request);
        $this->dispatcher->dispatch(new ServiceRequestEvent($request), 'request.created');

        return $request;
    }

    public function getRequest(int $id): ServiceRequest
    {
        if (null === ($request = $this->repository->find($id))) {
            throw new NotFoundHttpException('Request of id [' . $id . '] could not be found !');
        }
        return $request;
    }

    public function setRequestState(int $id, int $status): void
    {
        $request = $this->repository->find($id);
        $request->setStatus($status);
        $this->repository->save($request);
    }

    public function saveRequest(ServiceRequest $request)
    {
        $this->repository->save($request);
    }

    public function updateStatus(int $id, string $name): void
    {
        $request = $this->getRequest($id);
        $workflow = new RequestWorkflow($request->getStatus());
        if (null === ($state = $workflow->transition($name, $this->security->isGranted('ROLE_PARTNER')))) {
            throw new NotFoundHttpException('State not found !');
        }
        $this->updateStatusIfNecessary($request, $status);
    }

    public function getTransitions(int $id)
    {
        $request = $this->getRequest($id);
        $workflow = new RequestWorkflow($request->getStatus());
        return $workflow->transitions($this->security->isGranted('ROLE_PARTNER'));
    }

    private function updateStatusIfNecessary(ServiceRequest $request, int $status): void
    {
        if ($status !== $request->getStatus()) {
            $this->updateStatusWithDifferentValue($request, $status);
        }
    }

    private function updateStatusWithDifferentValue(ServiceRequest $request, int $status): void
    {
        $oldStatus = $request->getStatus();
        $request->setStatus($status);
        $this->dispatcher->dispatch(ServiceRequestEvent::create($request)
            ->setOldStatus($oldStatus)
            ->setNewStatus($request->getStatus()),
            ServiceRequestEvent::statusToString($status));
        $this->entityManager->flush();
    }

    public function updateRequest(int $id, ServiceRequestInput $input): ServiceRequest
    {
        $request = $this->getRequest($id);

        if ($input->isProrata() !== null && $request->isProrata() !== $input->isProrata()) {
            $request->setProrata($input->isProrata());
        }
        $this->dispatcher->dispatch(new ServiceRequestEvent($request), 'prorata.updated');
        $this->entityManager->flush();

        return $request;
    }

    public function transition(int $id, ?string $name): void
    {
        $request = $this->getRequest($id);
        $workflow = new RequestWorkflow($request->getStatus());
        $transition = $workflow->transition($name);
        $transition->check($this->security->isGranted('ROLE_PARTNER'));
        $request->setStatus($transition->getNextState());
        $this->dispatcher->dispatch(new ServiceRequestEvent($request), $transition->getEvent());
        $this->entityManager->flush();
    }
}
