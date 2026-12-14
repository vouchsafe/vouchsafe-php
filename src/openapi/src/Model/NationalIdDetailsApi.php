<?php

namespace Vouchsafe\OpenAPI\Model;

class NationalIdDetailsApi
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
     * Document number, if extracted. Otherwise null.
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
     * Issuing country code, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $issuingCountry;
    /**
     * ICAO MRZ format, if detected. Otherwise null.
     *
     * @var string|null
     */
    public ?string $icaoFormat;
    /**
     * Raw MRZ string, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $mrzCode;
}