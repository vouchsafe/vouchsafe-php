<?php

namespace Vouchsafe\OpenAPI\Model;

class FraudBlocklistAlertResponse
{
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $createdAt;
    /**
     * @var string|null
     */
    public ?string $acknowledgedAt;
    /**
     * @var string
     */
    public string $source;
    /**
     * @var list<string>
     */
    public array $matchedOn;
}