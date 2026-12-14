<?php

namespace Vouchsafe\OpenAPI\Model;

class RefereeEvidenceItemApi
{
    /**
     * A submitted vouch evidence.
     *
     * @var string
     */
    public string $step;
    /**
     * The overall outcome of the referee verification.
     *
     * @var string
     */
    public string $outcome;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * ISO 8601 timestamp for when the vouch request was sent to the referee.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * @var VouchDetailsApi
     */
    public VouchDetailsApi $extractedDetails;
    /**
     * @var VouchValidationsApi
     */
    public VouchValidationsApi $validations;
}