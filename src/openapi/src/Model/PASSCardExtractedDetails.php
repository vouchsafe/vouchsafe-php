<?php

namespace Vouchsafe\OpenAPI\Model;

class PASSCardExtractedDetails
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
     * Issuing organisation e.g. "citizencard", "young-scot".
     *
     * @var string|null
     */
    public ?string $issuer;
}