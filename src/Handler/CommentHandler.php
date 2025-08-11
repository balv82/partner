<?php

namespace App\Handler;

use App\DTO\CommentInput;
use App\Entity\Comment;
use App\Entity\ServiceRequest;
use App\Event\CommentEvent;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

readonly class CommentHandler
{
    public function __construct(private CommentRepository        $repository,
                                private Security                 $security,
                                private EntityManagerInterface   $entityManager,
                                private EventDispatcherInterface $eventDispatcher)
    {
    }

    public function getAllForRequest(\App\Entity\ServiceRequest $request): array
    {
        return $this->repository->findBy(['request' => $request], ['createdAt' => 'DESC']);
    }

    public function createComment(ServiceRequest $request, CommentInput $input): Comment
    {

        $comment = new Comment();
        $comment->setAuthor($this->security->getUser());
        $comment->setRequest($request);
        $comment->setCreatedAt(new \DateTimeImmutable());
        $comment->setContent($input->getContent());

        $this->entityManager->persist($comment);
        $this->entityManager->flush();;

        $this->eventDispatcher->dispatch(new CommentEvent($comment), 'comment.new');

        return $comment;
    }
}