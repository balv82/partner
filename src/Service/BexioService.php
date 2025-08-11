<?php

namespace App\Service;

use App\Entity\Position;
use App\Entity\Product;
use App\Entity\ServiceRequest;
use App\Handler\ProductHandler;
use Brick\Math\RoundingMode;
use Brick\Money\Money;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Attribute\Template;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Twig\Environment;
use Twig\TemplateWrapper;

class BexioService
{
    private Client $client;

    public function __construct(private readonly LoggerInterface $logger,
                                private readonly Environment $twig)
    {
        $this->client = new Client([
            'base_uri' => 'https://api.bexio.com/',
            'timeout' => 5.0,
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer eyJraWQiOiI2ZGM2YmJlOC1iMjZjLTExZTgtOGUwZC0wMjQyYWMxMTAwMDIiLCJhbGciOiJSUzI1NiJ9.eyJzdWIiOiJicnVuby5hbHZlc0BzZWN1cmVtaW5kLmNoIiwibG9naW5faWQiOiI0N2E1NjVlZC1jOTYwLTExZTktYjE2Mi1hNGJmMDExY2U4NzIiLCJjb21wYW55X2lkIjoibW5kbHhwd3dveGNlIiwidXNlcl9pZCI6MTU2NjQ3LCJhenAiOiJldmVybGFzdC10b2tlbi1vZmZpY2UtY2xpZW50Iiwic2NvcGUiOiJvcGVuaWQgcHJvZmlsZSBlbWFpbCBhbGwgdGVjaG5pY2FsIiwiaXNzIjoiaHR0cHM6XC9cL2lkcC5iZXhpby5jb20iLCJleHAiOjMyNzE3ODA2MzEsImlhdCI6MTY5NDk4MDYzMSwiY29tcGFueV91c2VyX2lkIjoxLCJqdGkiOiJhZGUzMjRiMC04YjBhLTRkNmEtOWQ3Yy02ZmE0OWIyZDU4MTEifQ.U-0vvPOyylTWo8EmtL0DAH5eituxMWaluOlCWYsPcW6KGSUYDLNVPqsmRezPb9TNE2788Q1SZVtXBV2g9Pfhw_J-VpbK21DC7X1HXV_STNzZsP1LfPXSUvE9sZA6fop2HF2BCJyuKeOe44ye5sx-QWO0IERWXWeG8iQZmhqWGrqAjo2Hzi04lFKiJ9mFgtwiYxw5qBITKBiyqaD12YeA-mO8Vah4t1SeuczS6bTKXmJPxzlEIH_P61RczrGz5dMRQcK6Q9F45L-DtsFqQwcF4lCAe_P1OOCl4QCCrPeLKrdJCc6hF6eJYHCcjwJEbaRjRFf2MFeL_DEZ6Cp0vXtdzqrRMSLgDqgzQB3l-ySeOJXj7PxJNMFvyTYpT-MtZjeTCFTAmT_dDKu8erPBS1aOLHGKBrSzS3QG_3N78as_ZAYwVZJxFRv66WmqzCz6zTqVWpyWPPB2DBtTYNrWOFa2i4Ml0vi1J1hiBCllQwl-5igBErK0BwWmhrxPoVlnT1aIah9nKEwAxHYO5WporNcH_dsDdCz-DBwYmc0Sncu7cI8rPbE7O5zAUQ74ZNA4zN2YS1eqiQknBAAkUHF0t_ZL_rnexFMPbAKfnGDWhCEwsrsGeEZXhT-lyaqhjnfvfFGimq68Yvh3FAN_VD1XGwgypdmL8yvG298BZqdHCVItox4'
            ]
        ]);
    }

    public function createQuote(ServiceRequest $request): ?int
    {
        $response = $this->client->request('POST', '/2.0/kb_offer', [
            'json' => $this->createQuoteRequest($request)
        ]);
        $data = json_decode($response->getBody(), true);
        return (int)$data['id'];
    }

    public function getQuotePdf(int $id) {
        $response = $this->client->request('GET', '/2.0/kb_offer/' . $id . '/pdf', ['timeout' => 10]);
        $data = json_decode($response->getBody(), true);
        $outputResponse = new StreamedResponse(function() use ($data) {
            $outputStream = fopen('php://output', 'wb');
            $inputStream = fopen('php://memory', 'r+');
            fwrite($inputStream, base64_decode($data['content']));
            rewind($inputStream);
            stream_copy_to_stream($inputStream, $outputStream);
        });
        $disposition = HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $data['name']);
        $outputResponse->headers->set('Content-Disposition', $disposition);
        $outputResponse->headers->set('Content-Type', $data['mime']);
        return $outputResponse;
    }

    private function calculateProrataTemporisMultiplier(bool $prorata): float
    {
        if (!$prorata) {
            return 12.0;
        }


        $startDate = new \DateTime();

        // calculate number of years
        $endOfYear = new \DateTime();
        $endOfYear->setDate((int)$startDate->format('Y'), 12, 31);
        $endOfYear->setTime(23, 59, 59);

        $startOfYear = new \DateTime();
        $startOfYear->setDate((int)$startDate->format('Y'), 1, 1);
        $startOfYear->setTime(0, 0, 1);

        $daysInYear = $endOfYear->diff($startOfYear)->days + 1;

        $days  = $endOfYear->diff($startDate)->days;

        return 12.0 * ($days / $daysInYear);
    }

    public function listArticles(): string
    {
        $response = $this->client->request('GET', '/2.0/article');
        return $response->getBody();
    }

    public function cancelQuote(int $id)
    {
        if (!$this->markQuoteAsDeclined($id)) {
            $this->logger->error('Cannot cancel quote');
        }
    }

    public function getInvoicePdf(int $id)
    {
        $response = $this->client->request('GET', '/2.0/kb_invoice/' . $id . '/pdf', ['timeout' => 10]);
        $data = json_decode($response->getBody(), true);
        $outputResponse = new StreamedResponse(function() use ($data) {
            $outputStream = fopen('php://output', 'wb');
            $inputStream = fopen('php://memory', 'r+');
            fwrite($inputStream, base64_decode($data['content']));
            rewind($inputStream);
            stream_copy_to_stream($inputStream, $outputStream);
        });
        $disposition = HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $data['name']);
        $outputResponse->headers->set('Content-Disposition', $disposition);
        $outputResponse->headers->set('Content-Type', $data['mime']);
        return $outputResponse;
    }

    private function getPositionDescription(Position $position, \DateTime $dateFrom, \DateTime $dateTo): string
    {
        $response = $this->client->request('GET', '/2.0/article/' . $position->getProduct()->getBexioId());
        $content = json_decode($response->getBody(), true);
        $result = '<strong>Partenaire - ' . $content['intern_name'] . '</strong><br /><br/>' .  substr($content['intern_description'], 0, strpos($content['intern_description'], '---'));

        $result .= '<p style="padding-top: 1rem; margin-top: 1rem; border-top: 1px solid black">Souscription Annuelle renouvelée automatiquement chaque année</p>';
        $result .= '<ul>';
        $result .= '<li><strong>Délai de résiliation:</strong>&nbsp; 2 mois avant échéance</li>';
        $result .= '<li><strong>Date:</strong>&nbsp;' . $dateFrom->format('d-m-Y') . '-' . $dateTo->format('d-m-Y') . '</li>';
        $result .= '<li><strong>Prix mensuel:</strong>&nbsp; CHF ' . $position->getCost() . '</li>';
        if ($position->getProduct()->getType() !== Product::ONE_SHOT) {
            $result .= '<li><strong>Nombre ' . ($position->getUnit() === 'h' ? 'd\'heures' : 'de jours') . ':</strong>&nbsp; ' . ($dateTo->diff($dateFrom)->m + 1) . '</li>';
        } else {
            $result .= '<li><strong>Nombre de mois:</strong>&nbsp; ' . ($dateTo->diff($dateFrom)->m + 1) . '</li>';
            $result .= '<li><strong>Nombre d\'actifs:</strong>&nbsp;' . $position->getAmount() . '</li>';
        }
        $result .= '</ul>';
        return $result;
    }

    public function deleteQuote(int $id): void
    {
        $response = $this->client->request('DELETE', '/2.0/kb_offer/' . $id);
        $data = json_decode($response->getBody(), true);
        if (!$data || !isset($data['success']) || $data['success'] !== true) {
            $this->logger->error('Could not delete quote: ' . $response->getBody());
            throw new \HttpResponseException('Error while deleting quote');
        }
    }

    public function acceptQuote(int $id)
    {
        $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/accept', [
            'json' => []
        ]);
        $data = json_decode($response->getBody(), true);
        if (!$data || !isset($data['success']) || $data['success'] !== true) {
            throw new \HttpResponseException('Error while accepting quote');
        }
    }

    public function declineQuote(int $id)
    {
        $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/reject', [
            'json' => []
        ]);
        $data = json_decode($response->getBody(), true);
        if (!$data || !isset($data['success']) || $data['success'] !== true) {
            throw new \HttpResponseException('Error while accepting quote');
        }
    }

    public function createInvoice(int $id): int
    {
        $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/invoice', [
            'json' => [],
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ]);
        $data = json_decode($response->getBody(), true);
        return $data['id'];
    }

    public function updateQuote(ServiceRequest $request)
    {
        $response = $this->client->request('GET', '/2.0/kb_offer/' . abs($request->getQuoteId()));
        $quote = json_decode($response->getBody(), true);

        $positions = [];
        $positions[] = ['text' => '<strong>Concerne</strong><br /><br />Installation pour ' . $request->getCustomer()->getName() . '<br /><br />Requête: ' . $request->getTnr(), 'type' => 'KbPositionText'];

        $validFrom = new \DateTime();
        $validTo = new \DateTime();
        $validTo->modify('+30 days');

        $multiplier = $this->calculateProrataTemporisMultiplier($request->isProrata());

        foreach ($request->getPositions() as $p) {
            $articleId = $p->getProduct()->getBexioId();
            $article = $this->getArticle($articleId);
            $positions[] = [
                'amount' => Money::of($p->getAmount(), 'CHF')->multipliedBy($multiplier, RoundingMode::HALF_UP)->getAmount(),
                'tax_id' => 3,
                'unit_price' => $p->getProduct()->getPrice(),
                'article_id' => $articleId,
                'text' => '<strong>' . $article['intern_name'] . '</strong><br /><br/>' .  $article['intern_description'],
                'type' => 'KbPositionArticle'
            ];
        }
        try {

            $response = $this->client->request('POST', '/2.0/kb_offer/' . abs($request->getQuoteId()), [
                'json' => [

                    'positions' => $positions
                ]
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getResponse()->getBody());
        }
    }

    private function getArticle(int $id): array
    {
        $response = $this->client->request('GET', '/2.0/article/' . $id);
        return json_decode($response->getBody(), true);
    }

    public function markQuoteAsSent(int $id)
    {
        try {
            $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/mark_as_sent');
            $data = json_decode($response->getBody(), true);
            return $data && isset($data['success']) && $data['success'] === true;
        } catch (\Exception $e) {
            $this->logger->error('Cannot set quote as sent: ' . $e->getMessage());
            return false;
        }
    }


    public function issueQuote(int $id): bool
    {
        try {
            $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/issue');
            $data = json_decode($response->getBody(), true);
            return ($data && isset($data['success']) && $data['success'] === true);
        } catch (\Exception $e) {
            $this->logger->error('Quote [' . $id . '] could not be issued: ' . $e->getMessage());
            return false;
        }
    }

    public function revertQuote(int $id): bool
    {
        try {
            $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/revertIssue');
            $data = json_decode($response->getBody(), true);
            return ($data && isset($data['success']) && $data['success'] === true);
        } catch (\Exception $e) {
            $this->logger->error('Quote [' . $id . '] could not be reverted: ' . $e->getMessage());
            return false;
        }
    }

    public function markQuoteAsAccepted(int $id): bool
    {
        try {
            $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/accept');
            $data = json_decode($response->getBody(), true);
            return $data && isset($data['success']) && $data['success'] === true;
        } catch (\Exception $e) {
            $this->logger->error('Cannot mark quote as accepted: ' . $e->getMessage());
            return false;
        }
    }

    public function markQuoteAsDeclined(int $id): bool
    {
        try {
            $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/reject');
            $data = json_decode($response->getBody(), true);
            return $data && isset($data['success']) && $data['success'] === true;
        } catch (\Exception $e) {
            $this->logger->error('Cannot mark quote as accepted: ' . $e->getMessage());
            return false;
        }
    }

    public function quoteToInvoice(int $id): int
    {
        $response = $this->client->request('POST', '/2.0/kb_offer/' . $id . '/invoice');
        $data = json_decode($response->getBody(), true);
        if (!$data || !isset($data['success']) || $data['success'] !== true) {
            throw new \HttpResponseException('Error while creating invoice');
        }
        return $data['id'];
    }

    private function createQuoteRequest(ServiceRequest $request)
    {
        $validFrom = new \DateTime();
        $validTo = new \DateTime();
        $validTo->modify('+30 days');

        return [
            'title' => $request->getTitle(),
            'contact_id' => $request->getRequestor()->getBexioId(),
            'user_id' => 1,
            'logopaper_id' => 1,
            'mwst_type' => 0,
            "payment_type_id" => 4,
            "mwst_is_net" => true,
            "show_position_taxes" => true,
            'language_id' => 2,
            'bank_account_id' => 3,
            'is_valid_from' => $validFrom->format('Y-m-d'),
            'is_valid_until' => $validTo->format('Y-m-d'),
            'currency_id' => 1,
            'positions' => $this->generateQuotePositions($request)
        ];
    }

    private function generateQuotePositions(ServiceRequest $request)
    {

        $positions = [$this->generateQuoteTitlePosition($request)];

        // calculate date until the end of the year
        $dateFrom = new \DateTime();
        $dateFrom->setDate((int)$dateFrom->format('Y'), 1, 1);
        $dateTo = new \DateTime();
        $dateTo->setDate((int)$dateFrom->format('Y'), 12, 31);

        foreach ($request->getPositions() as $p) {

            $multiplier = ($p->getType() === Product::ONE_SHOT) ? 1 : 12;
            $amount =  Money::of($p->getAmount(), 'CHF')
                ->multipliedBy($multiplier, RoundingMode::HALF_UP)
                ->getAmount();

            $positions[] = [
                'amount' => $amount,
                'tax_id' => 28,
                'unit_price' => $p->getProduct()->getCost(),
                'text' => '<strong>' . $p->getProduct()->getName() . '</strong>' . ($p->getProduct()->getDescription() !== null && strlen($p->getProduct()->getDescription()) > 0 ?
                        '<p style="margin-top: 2rem;" />' . $this->twig->createTemplate($p->getProduct()->getDescription())->render([
                            'price' => $p->getProduct()->getCost(),
                            'months' => $multiplier,
                            'amount' => $p->getAmount(),
                            'fromDate' => $dateFrom,
                            'toDate' => $dateTo
                        ]) : ''),
                'type' => 'KbPositionCustom'
            ];
        }

        return $positions;
    }

    private function generateQuoteTitlePosition(ServiceRequest $request): array
    {
        return [
            'text' => '<strong>Concerne</strong><br /><br />' .
                'Installation pour ' . $request->getCustomer()->getName() . '<br /><br />' .
                'Requête: ' . $request->getTnr(),
            'type' => 'KbPositionText'
        ];
    }
}