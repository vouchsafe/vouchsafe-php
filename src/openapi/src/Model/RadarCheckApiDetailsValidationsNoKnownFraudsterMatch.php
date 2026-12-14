<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RadarCheckApiDetailsValidationsNoKnownFraudsterMatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Aggregated risk level derived from matched flags, or null if no flags matched.
     *
     * @var string|null
     */
    public ?string $risk;
    /**
     * Human-readable descriptions for each matched flag.
     *
     * @var list<string>
     */
    public array $messages;
    /**
     * Fraudster flags that were matched. Empty when the check passed.
     *
     * @var list<string>
     */
    public array $flags;
    /**
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['risk' => 'risk', 'messages' => 'messages', 'flags' => 'flags', 'status' => 'status'];
    }
}