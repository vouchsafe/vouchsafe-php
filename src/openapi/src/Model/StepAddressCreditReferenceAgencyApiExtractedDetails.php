<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class StepAddressCreditReferenceAgencyApiExtractedDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Source of the address information.
     *
     * @var string|null
     */
    public ?string $addressSource;
    /**
     * Structured address, or null for legacy records with only inline fields.
     *
     * @var StepAddressCreditReferenceAgencyApiExtractedDetailsAddress|null
     */
    public ?StepAddressCreditReferenceAgencyApiExtractedDetailsAddress $address;
    /**
     * Postcode of the address.
     *
     * @var string|null
     */
    public ?string $postcode;
    /**
     * First line of the address.
     *
     * @var string|null
     */
    public ?string $firstLineOfAddress;
    /**
     * Last name that was checked against the official records.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * First name that was checked against the official records.
     *
     * @var string|null
     */
    public ?string $firstName;
    public function definedProperties(): array
    {
        return ['addressSource' => 'address_source', 'address' => 'address', 'postcode' => 'postcode', 'firstLineOfAddress' => 'first_line_of_address', 'lastName' => 'last_name', 'firstName' => 'first_name'];
    }
}