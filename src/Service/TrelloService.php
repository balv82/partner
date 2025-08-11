<?php

namespace App\Service;

use App\Entity\ServiceRequest;
use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;

class TrelloService
{
    public function __construct(private readonly string $trelloKey,
                                private readonly string $trelloToken,
                                private readonly string $trelloIdList)
    {
        $this->client = new Client([
            'base_uri' => 'https://api.trello.com/',
            'timeout' => 5.0,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ]
        ]);
    }

    public function create(ServiceRequest $request)
    {
        $response = $this->client->request('POST', '/1/cards', [
            'json' => [
                'key' => $this->trelloKey,
                'token' => $this->trelloToken,
                'idList' => $this->trelloIdList,
                'name' => '[PP] ' . $request->getCustomer()->getName() . ' (' . $request->getRequestor()->getCompany()->getName() . ') - ' . $request->getTitle(),
                'desc' => $request->getRemark()
            ]
        ]);
        $data = json_decode($response->getBody(), true);
        return $data['id'] ?? 0;
    }
}