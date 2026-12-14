<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class OfaCheckApiDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var OfaCheckApiDetailsSignals
     */
    public OfaCheckApiDetailsSignals $signals;
    /**
     * Footprint score for the supplied contact detail, or null if unavailable.
     *
     * @var float|null
     */
    public ?float $score;
    /**
     * The minimum score required to pass the footprint check.
     *
     * @var float|null
     */
    public ?float $threshold;
    public function definedProperties(): array
    {
        return ['signals' => 'signals', 'score' => 'score', 'threshold' => 'threshold'];
    }
}