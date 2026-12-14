<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class StepAddressDigitalIdApiExtractedDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Structured address, or null for legacy records with only inline fields.
     *
     * @var StepAddressDigitalIdApiExtractedDetailsAddress|null
     */
    public ?StepAddressDigitalIdApiExtractedDetailsAddress $address;
    /**
     * @var string|null
     */
    public ?string $postcode;
    /**
     * @var string|null
     */
    public ?string $firstLineOfAddress;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'postcode' => 'postcode', 'firstLineOfAddress' => 'first_line_of_address'];
    }
}