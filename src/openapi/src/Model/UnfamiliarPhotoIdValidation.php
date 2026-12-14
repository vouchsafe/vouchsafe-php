<?php

namespace Vouchsafe\OpenAPI\Model;

class UnfamiliarPhotoIdValidation
{
    /**
     * @var Pass|FailUnfamiliarPhotoIdFailedReason
     */
    public $requiredFieldsExtracted;
    /**
     * @var Pass|FailUnfamiliarPhotoIdFailedReason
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
     * @var ScoreCheckDocumentDimensionsErrorCodeAnyOf
     */
    public $documentDimensionsMatched;
    /**
     * @var Pass|FailDocumentFaceErrorCode
     */
    public $documentContainsFace;
    /**
     * @var ScoreCheckFaceMatchErrorCodeAnyOf
     */
    public $faceMatch;
}