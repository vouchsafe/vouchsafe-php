<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ClaimDetailsAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The street number, with any flat or unit number in front, e.g. `"10"` or `"Flat 2, 10"`.
     *
     * @var string
     */
    public string $residenceNumber;
    /**
     * The name of the building, e.g. `"Rose Cottage"` or `"Rose Court"`.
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
     * State, province, or county.
     *
     * @var string
     */
    public string $region;
    /**
     * ISO 3166-1 alpha-2 country code.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['residenceNumber' => 'residence_number', 'buildingName' => 'building_name', 'street' => 'street', 'city' => 'city', 'postcode' => 'postcode', 'country' => 'country', 'region' => 'region', 'countryCode' => 'country_code'];
    }
}