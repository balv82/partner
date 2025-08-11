<?php

namespace App\Service;

use App\DTO\InputInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

readonly class InputValueResolver implements ValueResolverInterface
{
    public function __construct(private SerializerInterface $serializer,
                                private ValidatorInterface  $validator)
    {
    }

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $argumentType = $argument->getType();
        if (!$argumentType || !is_subclass_of($argumentType, InputInterface::class, true)) {
            return [];
        }

        $groups = [];

        if ($request->isMethod('post')) {
            $groups[] = 'create';
        } else if ($request->isMethod('put')) {
            $groups[] = 'update';
        }

        $object = $this->serializer->deserialize(
            $request->getContent(),
            $argumentType,
            'json'
        );

        $errors = $this->validator->validate($object, null, $groups);
        if (count($errors) > 0) {
            $errorsString = (string) $errors;
            throw new BadRequestHttpException($errorsString);
        }

        return [
            $object
        ];
    }
}