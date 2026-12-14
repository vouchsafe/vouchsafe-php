<?php

namespace Vouchsafe\OpenAPI\Model;

class UnfamiliarPhotoIdExtractedDetails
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
     * Extracted date of birth (YYYY-MM-DD), or undefined if not available.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * Extracted expiry date (YYYY-MM-DD), or undefined if not available.
     *
     * @var string
     */
    public string $expirationDate;
}