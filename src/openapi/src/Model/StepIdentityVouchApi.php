<?php

namespace Vouchsafe\OpenAPI\Model;

class StepIdentityVouchApi
{
    /**
     * Proof of identity.
     *
     * @var string
     */
    public string $step;
    /**
     * When the user provided this evidence, in ISO 8601 format.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Overall outcome of the evidence submission.
     *
     * @var string
     */
    public string $outcome;
    /**
     * How the user proved their identity.
     *
     * @var string
     */
    public string $method;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * @var VouchDetailsApi
     */
    public VouchDetailsApi $extractedDetails;
    /**
     * @var VouchValidationsApi
     */
    public VouchValidationsApi $validations;
}