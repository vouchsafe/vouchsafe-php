<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ScoreCheckDocumentDimensionsErrorCodeAnyOf implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<string>|list<string>
     */
    public array $failedReasons;
    /**
     * @var float|null
     */
    public ?float $score;
    /**
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['failedReasons' => 'failed_reasons', 'score' => 'score', 'status' => 'status'];
    }
}