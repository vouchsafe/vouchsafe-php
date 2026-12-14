<?php

namespace Vouchsafe\OpenAPI\Model;

class RightToWorkExtractedDetails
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
     * @var EvisaConditionsSuccess|EvisaConditionsFailed
     */
    public $evisaConditions;
}