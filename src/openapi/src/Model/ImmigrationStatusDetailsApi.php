<?php

namespace Vouchsafe\OpenAPI\Model;

class ImmigrationStatusDetailsApi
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
     * Share code used to check a person's immigration status (e.g., Settled, Skilled Worker, Youth Mobility Scheme).
     *
     * @var string|null
     */
    public ?string $shareCode;
    /**
     * GOV.UK reference number for the check, if evisa record was found. Otherwise null.
     *
     * @var string|null
     */
    public ?string $referenceNumber;
    /**
     * Immigration status label (for example Settled, Skilled Worker), if record was found. Otherwise null.
     *
     * @var string|null
     */
    public ?string $immigrationStatus;
    /**
     * ISO 3166-1 alpha-3 nationality code (for example NGA), if record was found. Otherwise null.
     *
     * @var string|null
     */
    public ?string $nationality;
    /**
     * Expiry date in yyyy-MM-dd, or null for indefinite statuses (for example Settled, ILR).
     *
     * @var string|null
     */
    public ?string $expirationDate;
    /**
     * Start date in yyyy-MM-dd, or null for indefinite statuses (for example Settled, ILR).
     *
     * @var string|null
     */
    public ?string $issueDate;
}