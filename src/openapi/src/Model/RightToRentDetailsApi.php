<?php

namespace Vouchsafe\OpenAPI\Model;

class RightToRentDetailsApi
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
     * Share code used to check a person's right to rent property in the UK.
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