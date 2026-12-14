<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class OfaCheckApiDetailsSignals implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Signals that contributed negatively to the footprint score.
     *
     * @var list<string>
     */
    public array $negative;
    /**
     * Signals that contributed positively to the footprint score.
     *
     * @var list<string>
     */
    public array $positive;
    public function definedProperties(): array
    {
        return ['negative' => 'negative', 'positive' => 'positive'];
    }
}