<?php

namespace Vouchsafe\OpenAPI\Model;

class StepIdentityPhotoIdApi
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
     * @var CitizenCardDetailsApi|PassportDetailsApi|DrivingLicenceDetailsApi|YoungScotDetailsApi|NecDetailsApi|NationalIdDetailsApi|UnfamiliarPhotoIdDetailsApi
     */
    public $extractedDetails;
    /**
     * Each check run on the document, and whether it passed. Empty while `outcome` is `in_progress`.
     *
     * @var RecordStringNever
     */
    public RecordStringNever $validations;
}