<?php

namespace Vouchsafe\OpenAPI\Model;

class PassportExtractedDetails
{
    /**
     * Extracted first name, or null if unavailable.
     *
     * @var string|null
     */
    public ?string $firstName;
    /**
     * Extracted last name, or null if unavailable.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * Extracted card or document number, or null if unavailable.
     *
     * @var string|null
     */
    public ?string $documentNumber;
    /**
     * Extracted date of birth (YYYY-MM-DD), or null if unavailable.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * Extracted expiry date (YYYY-MM-DD), or null if unavailable.
     *
     * @var string|null
     */
    public ?string $expirationDate;
    /**
     * Date the passport was issued (YYYY-MM-DD), or null if unavailable. Sourced from the VIZ, not the MRZ.
     *
     * @var string|null
     */
    public ?string $dateOfIssue;
    /**
     * Issuing country as an ISO 3166-1 alpha-3 code (e.g. "GBR"), or null if unavailable.
     *
     * @var string|null
     */
    public ?string $issuingCountry;
    /**
     * ICAO document format (e.g. "TD3"), or null if unavailable.
     *
     * @var string|null
     */
    public ?string $icaoFormat;
    /**
     * Raw MRZ string extracted from the document, or null if unavailable.
     *
     * @var string|null
     */
    public ?string $mrzCode;
}