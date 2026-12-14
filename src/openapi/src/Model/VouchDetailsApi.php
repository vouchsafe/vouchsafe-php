<?php

namespace Vouchsafe\OpenAPI\Model;

class VouchDetailsApi
{
    /**
     * The referee verification ID. Results can be retrieved from the GetVerification endpoint.
     *
     * @var string
     */
    public string $refereeVerificationId;
    /**
     * Relationship to the user when a personal referee is used.
     *
     * @var string|null
     */
    public ?string $relationship;
    /**
     * The referee's organisation when a professional referee is used.
     *
     * @var string|null
     */
    public ?string $organisation;
}