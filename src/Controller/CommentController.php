<?php

namespace App\Controller;

use App\DTO\CommentInput;
use App\Handler\CommentHandler;
use App\Handler\RequestHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Annotation\Route;

class CommentController extends AbstractController
{
    public function  __construct(private readonly CommentHandler $handler,
                                 private readonly RequestHandler $requestHandler)
    {
    }

    #[Route('/api/comments', name: 'api_comment_list', methods: ['GET'])]
    public function listComments(#[MapQueryParameter(name: 'request')] int $requestId): Response
    {
        $request = $this->requestHandler->getRequest($requestId);
        $comments = $this->handler->getAllForRequest($request);
        return $this->json($comments, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/comments', name: 'api_comment_post', methods: ['POST'])]
    public function createComment(CommentInput $input): Response
    {
        $request = $this->requestHandler->getRequest($input->getRequest());
        $comment = $this->handler->createComment($request, $input);
        return $this->json($comment, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    private function getDefaultContext(): array
    {
        return [
            'groups' => ['comment:read']
        ];
    }
}
