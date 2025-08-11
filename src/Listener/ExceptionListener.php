<?php

namespace App\Listener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ExceptionListener
{
    #[AsEventListener(event: 'kernel.exception')]
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $request = $event->getRequest();

        $data = [
            'title' => 'Generic Exception',
            'message' => $exception->getMessage(),
            'code' => $exception->getCode(),
            'trace' => $exception->getTrace()
        ];

        if ($exception instanceof HttpExceptionInterface) {
            $data['status'] = $exception->getStatusCode();
            $data['title'] = Response::$statusTexts[$exception->getStatusCode()];
        }

        $response = new JsonResponse($data);

        if ($exception instanceof HttpExceptionInterface) {
            $response->headers->replace($exception->getHeaders());
        } else {
            $response->setStatusCode(REsponse::HTTP_INTERNAL_SERVER_ERROR);
        }

        $response->headers->set('Content-Type', 'application/problem+json');

        $event->setResponse($response);
    }
}