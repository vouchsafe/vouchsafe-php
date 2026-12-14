<?php

namespace Vouchsafe\OpenAPI\Model;

class DrivingLicenceValidation
{
    /**
     * @var Pass|FailDrivingLicenceFailedReason
     */
    public $requiredFieldsExtracted;
    /**
     * @var Pass|FailDrivingLicenceFailedReason
     */
    public $hasNotExpired;
    /**
     * @var Pass|FailSpecimenErrorCode
     */
    public $notSpecimen;
    /**
     * @var Pass|FailTamperingErrorCode
     */
    public $notScreenshot;
    /**
     * @var ScoreCheckDocumentDimensionsErrorCodeAnyOf0|ScoreCheckDocumentDimensionsErrorCodeAnyOf1
     */
    public $documentDimensionsMatched;
    /**
     * @var Pass|FailDrivingLicenceFailedReason
     */
    public $documentFeaturesPresent;
    /**
     * @var Pass|FailDocumentFaceErrorCode
     */
    public $documentContainsFace;
    /**
     * @var ScoreCheckFaceMatchErrorCodeAnyOf0|ScoreCheckFaceMatchErrorCodeAnyOf1
     */
    public $faceMatch;
}