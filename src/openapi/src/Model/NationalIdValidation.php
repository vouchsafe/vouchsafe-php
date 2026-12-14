<?php

namespace Vouchsafe\OpenAPI\Model;

class NationalIdValidation
{
    /**
     * @var Pass|FailMrzPhotoIdFailedReason
     */
    public $requiredFieldsExtracted;
    /**
     * @var CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOf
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
    /**
     * @var Pass|FailFailedReasonMRZNOTTD1OrFailedReasonINCOMPLETEMRZDATA
     */
    public $icaoFormatValid;
}