<?php

namespace Vouchsafe\OpenAPI\Model;

class PASSCardValidation
{
    /**
     * @var Pass|FailPASSCardFailedReason
     */
    public $matchesIssuerDatabase;
    /**
     * @var Pass|FailPASSCardFailedReason
     */
    public $requiredFieldsExtracted;
    /**
     * @var CompoundIdentifiersCheckPASSCardFailedReasonAnyOf0|CompoundIdentifiersCheckPASSCardFailedReasonAnyOf1
     */
    public $compoundIdentifiersMatch;
    /**
     * @var Pass|FailPASSCardFailedReason
     */
    public $identifierFormatValid;
    /**
     * @var Pass|FailPASSCardFailedReason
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
}