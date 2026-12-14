<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ScoreCheckDocumentDimensionsErrorCodeAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var float
     */
    public float $score;
    /**
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['score' => 'score', 'status' => 'status'];
    }
}