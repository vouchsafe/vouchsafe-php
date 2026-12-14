<?php

namespace Vouchsafe\OpenAPI\Model;

class DigitalIdExtractedDetailsApi
{
    /**
     * First name, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $firstName;
    /**
     * Last name, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * Date of birth (YYYY-MM-DD), if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * First line of address, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $firstLineOfAddress;
    /**
     * Postcode, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $postcode;
    /**
     * Structured address, if available.
     *
     * @var DigitalIdExtractedDetailsApiAddress|null
     */
    public ?DigitalIdExtractedDetailsApiAddress $address;
    /**
     * Phone number, if provided by the provider.
     *
     * @var string
     */
    public string $phoneNumber;
    /**
     * Nationality, if provided by the provider.
     *
     * @var string
     */
    public string $nationality;
    /**
     * Document number, if provided by the provider.
     *
     * @var string
     */
    public string $documentNumber;
    /**
     * Document type (for example IdCard), if provided by the provider.
     *
     * @var string
     */
    public string $documentType;
    /**
     * Document issue date (YYYY-MM-DD), if provided by the provider.
     *
     * @var string
     */
    public string $issueDate;
    /**
     * Document expiration date (YYYY-MM-DD), if provided by the provider.
     *
     * @var string
     */
    public string $expirationDate;
    /**
     * Issuing country, if provided by the provider.
     *
     * @var string
     */
    public string $issuingCountry;
    /**
     * Immigration status, if provided by the provider (eVisa flows).
     *
     * @var string
     */
    public string $immigrationStatus;
    /**
     * UK Home Office share code. Only present for eVisa flows.
     *
     * @var string
     */
    public string $shareCode;
    /**
     * GOV.UK reference number for the check. Only present for eVisa flows.
     *
     * @var string
     */
    public string $referenceNumber;
    /**
     * Start date (YYYY-MM-DD) of the immigration permission. Only present for ImmigrationStatus and RightToRent eVisa flows.
     *
     * @var string
     */
    public string $validFrom;
    /**
     * @var EvisaConditionsSuccessApi|EvisaConditionsFailedApi
     */
    public $evisaConditions;
}