<?php

namespace Vouchsafe\OpenAPI\Model;

class AddressInput
{
    /**
     * The street number, with any flat or unit number in front, e.g. `"10"` or `"Flat 2, 10"`.
     * 
     * Required for the credit bureau check, unless `building_name` is provided.
     *
     * @var string
     */
    public string $residenceNumber;
    /**
     * The name of the building, e.g. `"Rose Cottage"` or `"Rose Court"`.
     * 
     * Required for the credit bureau check, unless `residence_number` is provided.
     *
     * @var string
     */
    public string $buildingName;
    /**
     * The street or road name. Optional, but leaving it out may lower match rates.
     *
     * @var string
     */
    public string $street;
    /**
     * The city or town. Required for CreditBureau.
     *
     * @var string
     */
    public string $city;
    /**
     * The postcode. Required for CreditBureau.
     *
     * @var string
     */
    public string $postcode;
    /**
     * The state, province or county. Optional.
     *
     * @var string
     */
    public string $region;
    /**
     * The two-letter ISO 3166-1 alpha-2 country code, e.g. `"GB"`. Required for CreditBureau.
     *
     * @var string
     */
    public string $countryCode;
}