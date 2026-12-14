<?php

namespace Vouchsafe\OpenAPI\Model;

class AddressDetailsApi
{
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
}