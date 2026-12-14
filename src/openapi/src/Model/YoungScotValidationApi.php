<?php

namespace Vouchsafe\OpenAPI\Model;

class YoungScotValidationApi
{
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $requiredFieldsExtracted;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $photoIdTypeAccepted;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $issuingCountryAllowed;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $documentContainsFace;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $dateFieldsValid;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $notSampleOrInternalUse;
    /**
     * Whether the correct document dimensions were detected (with score).
     *
     * @var YoungScotValidationApiDocumentBordersDetected
     */
    public YoungScotValidationApiDocumentBordersDetected $documentBordersDetected;
    /**
     * Whether the photo ID face matches the video selfie (with score).
     *
     * @var YoungScotValidationApiFaceMatch
     */
    public YoungScotValidationApiFaceMatch $faceMatch;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $datesOfBirthConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $namesConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeOver18;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeBiometricsDissimilar;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $tamperingSignalsCheck;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $securityFeaturesPresent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $identifierFormatValid;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $hasNotExpired;
}