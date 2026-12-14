<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class GetSmartLookupResponseAddress implements AdditionalPropertiesInterface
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
     * The street or road name.
     *
     * @var string
     */
    public string $street;
    /**
     * The city or town.
     *
     * @var string
     */
    public string $city;
    /**
     * The postcode.
     *
     * @var string
     */
    public string $postcode;
    /**
     * The country name, e.g. `"United Kingdom"`.
     *
     * @var string
     */
    public string $country;
    /**
     * The state, province or county.
     *
     * @var string
     */
    public string $region;
    /**
     * The two-letter ISO 3166-1 alpha-2 country code, e.g. `"GB"`.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['residenceNumber' => 'residence_number', 'buildingName' => 'building_name', 'street' => 'street', 'city' => 'city', 'postcode' => 'postcode', 'country' => 'country', 'region' => 'region', 'countryCode' => 'country_code'];
    }
}