<?php

namespace Vouchsafe\OpenAPI\Model;

class NationalIdValidation
{
    /**
     * @var Pass|FailMrzPhotoIdFailedReason
     */
    public $requiredFieldsExtracted;
    /**
     * @var CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOf0|CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOf1
     */
    public $compoundIdentifiersMatch;
    /**
     * @var Pass|FailMrzPhotoIdFailedReason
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
     * @var Pass|FailDocumentFaceErrorCode
     */
    public $documentContainsFace;
    /**
     * @var ScoreCheckFaceMatchErrorCodeAnyOf0|ScoreCheckFaceMatchErrorCodeAnyOf1
     */
    public $faceMatch;
    /**
     * @var Pass|FailFailedReasonMRZNOTTD1OrFailedReasonINCOMPLETEMRZDATA
     */
    public $icaoFormatValid;
}