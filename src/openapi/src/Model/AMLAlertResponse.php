<?php

namespace Vouchsafe\OpenAPI\Model;

class AMLAlertResponse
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
     * @var list<AlertMatchResponse>
     */
    public array $matches;
}