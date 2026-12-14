<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class AmlCheckApiDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Sanctions list matches found. Empty when the check passed.
     *
     * @var list<AmlMatchApi>
     */
    public array $matches;
    /**
     * The score threshold above which a match is considered a hit.
     *
     * @var float|null
     */
    public ?float $threshold;
    public function definedProperties(): array
    {
        return ['matches' => 'matches', 'threshold' => 'threshold'];
    }
}