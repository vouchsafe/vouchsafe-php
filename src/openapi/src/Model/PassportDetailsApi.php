<?php

namespace Vouchsafe\OpenAPI\Model;

class PassportDetailsApi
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
     * Date of birth, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * Passport number, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $documentNumber;
    /**
     * Expiry date, if present and extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $expirationDate;
    /**
     * Issue date, if present and extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $issueDate;
    /**
     * Issuing country code, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $issuingCountry;
    /**
     * Raw MRZ string, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $mrzCode;
    /**
     * ICAO MRZ format, if detected. Otherwise null.
     *
     * @var string|null
     */
    public ?string $icaoFormat;
}