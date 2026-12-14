<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VideoSelfieCheckApiValidationsLivenessCheck implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Liveness score, or null if unavailable.
     *
     * @var float|null
     */
    public ?float $score;
    /**
     * Whether the liveness check passed or failed.
     *
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['score' => 'score', 'status' => 'status'];
    }
}