<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class StepAddressCreditReferenceAgencyApiExtractedDetailsAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * House or flat number, e.g. "10" or "Flat 1".
     *
     * @var string
     */
    public string $residenceNumber;
    /**
     * House or building name, e.g. "Rose Cottage".
     *
     * @var string
     */
    public string $buildingName;
    /**
     * @var string
     */
    public string $street;
    /**
     * @var string
     */
    public string $city;
    /**
     * @var string
     */
    public string $postcode;
    /**
     * @var string
     */
    public string $country;
    /**
     * ISO 3166-1 alpha-2 country code.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * State, province, or county.
     *
     * @var string
     */
    public string $region;
    public function definedProperties(): array
    {
        return ['residenceNumber' => 'residence_number', 'buildingName' => 'building_name', 'street' => 'street', 'city' => 'city', 'postcode' => 'postcode', 'country' => 'country', 'countryCode' => 'country_code', 'region' => 'region'];
    }
}