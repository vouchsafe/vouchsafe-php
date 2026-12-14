<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VideoSelfieCheckApiValidationsRefereeDissimilarityCheck implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dissimilarity score, or null if unavailable.
     *
     * @var float|null
     */
    public ?float $score;
    /**
     * Whether the dissimilarity check passed or failed.
     *
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['score' => 'score', 'status' => 'status'];
    }
}