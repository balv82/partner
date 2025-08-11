<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotAcceptableHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;

use function PHPSTORM_META\type;

class CallbackController extends AbstractController
{
    #[Route('/trello/callback', name: 'trello_callback')]
    public function index(Request $request, LoggerInterface $logger): Response
    {
        $body = (string)$request->getContent();
        $data = json_decode($body, true);
        if (!isset($data['action']) && !isset($data['action']['type'])) {
            $logger->warning('Unknown callback found: ' . $body);
            throw new NotAcceptableHttpException('Unknown callback method');
        }
        
        $type = $data['action']['type'];
        if ($type !== 'updateCard') {
            throw new NotAcceptableHttpException('Only updated are accepted');
        }

        if (!isset($data['action']['data']) && !isset($data['action']['data']['card'])) {
            return $this->json(['success' => false]);
        }

        $card = $data['action']['data']['card'];
        $card['id'];
        $card['listBefore.id']; // 6446725fe83250792bd1b516 - Top prioritaire
        $card['listAfter.id']; // 646fc3683ddb798b78e0cd2c - A facturer
        
    }
}
