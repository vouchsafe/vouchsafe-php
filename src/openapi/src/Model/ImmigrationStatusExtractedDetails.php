<?php

namespace Vouchsafe\OpenAPI\Model;

class ImmigrationStatusExtractedDetails
{
    /**
     * @var string
     */
    public string $firstName;
    /**
     * @var string
     */
    public string $lastName;
    /**
     * @var string
     */
    public string $dateOfBirth;
    /**
     * @var string
     */
    public string $shareCode;
    /**
     * @var string
     */
    public string $referenceNumber;
    /**
     * Expiration date in `yyyy-MM-dd` format, or `null` for indefinite statuses (e.g. Settled, ILR).
     *
     * @var string|null
     */
    public ?string $expirationDate;
    /**
     * ISO 3166-1 alpha-3 nationality code (e.g. "NGA"). Only present for ImmigrationStatus.
     *
     * @var string
     */
    public string $nationality;
    /**
     * Immigration status string (e.g. "Settled", "Skilled Worker"). Only present for ImmigrationStatus.
     *
     * @var string
     */
    public string $immigrationStatus;
    /**
     * Start date in `yyyy-MM-dd` format, or `null` for indefinite statuses (e.g. Settled, ILR).
     * Only returned for `ImmigrationStatus` and `RightToRent` sub-types — not returned for `RightToWork`.
     *
     * @var string|null
     */
    public ?string $validFrom;
}