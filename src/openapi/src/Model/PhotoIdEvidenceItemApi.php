<?php

namespace Vouchsafe\OpenAPI\Model;

class PhotoIdEvidenceItemApi
{
    /**
     * A submitted Photo ID evidence.
     *
     * @var string
     */
    public string $step;
    /**
     * The overall outcome of the document submission.
     *
     * @var string
     */
    public string $outcome;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * ISO 8601 timestamp for when this evidence attempt was started.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Files captured or uploaded for this evidence item.
     *
     * @var list<ArtefactApi>
     */
    public array $artefacts;
    /**
     * @var CitizenCardDetailsApi|PassportDetailsApi|DrivingLicenceDetailsApi|YoungScotDetailsApi|NecDetailsApi|NationalIdDetailsApi|UnfamiliarPhotoIdDetailsApi
     */
    public $extractedDetails;
    /**
     * @var PassportValidationApi|DrivingLicenceValidationApi|NationalIdValidationApi|CitizenCardValidationApi|YoungScotValidationApi|NecValidationApi|IdCardValidationApi|UnfamiliarPhotoIdValidationApi
     */
    public $validations;
}