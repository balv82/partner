<?php

namespace App\Util;

use App\Entity\Position;
use App\Entity\ServiceRequest;
use Brick\Math\RoundingMode;
use Brick\Money\Money;
use Twig\Environment;

readonly class BexioQuoteCreator
{
    private string $title;
    private int $contactId;
    private \DateTime $validFrom;
    private \DateTime $validTo;
    private array $positions;
    private Environment $twig;

    private function __construct(private readonly ServiceRequest $request)
    {
    }

    public static function create(ServiceRequest $request): BexioQuoteCreator
    {
        return new self($request);
    }

    public function withTemplating(Environment $twig): self
    {
        $this->twig = $twig;
        return $this;
    }

    public function build(): self
    {
        $this->buildMetadata();
        $this->buildPositions();
        return $this;
    }

    private function buildMetadata(): void
    {
        $this->setTitle();
        $this->setContact();
        $this->setDates();
    }

    private function setTitle(): void
    {
        $this->title = $this->request->getTitle();
    }

    private function setContact(): void
    {
        $this->contactId = $this->request->getRequestor()->getBexioId();
    }

    private function setDates(): void
    {
        $this->validFrom = new \DateTime();
        $this->validTo = new \DateTime();
        $this->validTo->setDate((int)$this->validFrom->format('Y'), 12, 31);
        if (!$this->request->isProrata()) {
            $this->validFrom->setDate((int)$this->validFrom->format('Y'), 1, 1);
        }
    }

    private function buildPositions(): void
    {
        foreach ($this->request->getPositions() as $position) {
            $this->buildPosition($position);
        }
    }

    private function buildPosition(Position $position): void
    {
        $this->positions[] = [
            'amount' => $position->getAmount(),
            'tax_id' => 28,
            'unit_price' => $position->getProduct()->getCost(),
            'text' => $this->renderPositionText($position),
            'type' => 'KbPositionCustom'
        ];
    }

    public function json(): array
    {
        return [
            'title' => $this->title,
            'contact_id' => $this->contactId,
            'user_id' => 1,
            'logopaper_id' => 1,
            'mwst_type' => 0,
            "payment_type_id" => 4,
            "mwst_is_net" => true,
            "show_position_taxes" => true,
            'language_id' => 2,
            'bank_account_id' => 3,
            'is_valid_from' => $this->validFrom->format('Y-m-d'),
            'is_valid_until' => $this->validTo->format('Y-m-d'),
            'currency_id' => 1,
            'positions' => $this->positions
        ];
    }

    private function renderPositionText(Position $position): string
    {
        $template = '';

        if ($position->getProduct()->getDescription() !== null && strlen($position->getProduct()->getDescription()) > 0) {
            $template = $this->twig->createTemplate($position->getProduct()->getDescription())->render([
                'price' => $position->getProduct()->getCost(),
                'months' => 12,
                'amount' => $position->getAmount(),
                'fromDate' => $this->validFrom,
                'toDate' => $this->validTo
            ]);
        }

        return '<strong>' . $position->getProduct()->getName() . '</strong>' . $template;
    }
}