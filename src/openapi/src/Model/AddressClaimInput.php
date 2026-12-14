<?php

namespace Vouchsafe\OpenAPI\Model;

class AddressClaimInput
{
    /**
     * The street number, with any flat or unit number in front, e.g. `"10"` or `"Flat 2, 10"`.
     * 
     * Required unless `building_name` is provided.
     *
     * @var string
     */
    public string $residenceNumber;
    /**
     * The name of the building, e.g. `"Rose Cottage"` or `"Rose Court"`.
     * 
     * Required unless `residence_number` is provided.
     *
     * @var string
     */
    public string $buildingName;
    /**
     * Street / road name. Optional — some addresses have no street.
     *
     * @var string
     */
    public string $street;
    /**
     * City / town. Required.
     *
     * @var string
     */
    public string $city;
    /**
     * Postcode. Optional — not all countries use postcodes. Must be a valid postcode when provided.
     *
     * @var string
     */
    public string $postcode;
    /**
     * State, province, or county. Optional.
     *
     * @var string
     */
    public string $region;
    /**
     * ISO 3166-1 alpha-2 country code, e.g. "GB". Required.
     *
     * @var string
     */
    public string $countryCode;
}