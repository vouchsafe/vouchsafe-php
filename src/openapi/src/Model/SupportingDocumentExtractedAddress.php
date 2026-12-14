<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentExtractedAddress
{
    /**
     * @var string
     */
    public string $residenceNumber;
    /**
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
     * State, province, or county.
     *
     * @var string
     */
    public string $region;
}