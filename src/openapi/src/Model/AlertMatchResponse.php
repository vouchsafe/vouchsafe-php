<?php

namespace Vouchsafe\OpenAPI\Model;

class AlertMatchResponse
{
    /**
     * @var string
     */
    public string $id;
    /**
     * @deprecated
     *
     * @var string|null
     */
    public ?string $opensanctionsId;
    /**
     * @var string
     */
    public string $caption;
    /**
     * @var string
     */
    public string $entityType;
    /**
     * @var list<DatasetReference>
     */
    public array $datasets;
    /**
     * @var float
     */
    public float $score;
}