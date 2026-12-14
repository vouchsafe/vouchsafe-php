<?php

namespace Vouchsafe\OpenAPI\Model;

class StepIdentityDigitalIdApi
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
     * The files collected, such as document images. Download each one using its `key`.
     *
     * @var list<ArtefactApi>
     */
    public array $artefacts;
    /**
     * @var DigitalIdExtractedDetailsApi
     */
    public DigitalIdExtractedDetailsApi $extractedDetails;
    /**
     * @var DigitalIdValidationsApi
     */
    public DigitalIdValidationsApi $validations;
}