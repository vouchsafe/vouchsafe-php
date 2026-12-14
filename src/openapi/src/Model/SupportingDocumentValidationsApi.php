<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentValidationsApi
{
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $requiredFieldsExtracted;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $categoryMatch;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $documentAgeValid;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $documentUnique;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $dateFieldsValid;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $namesConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $addressesConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $datesOfBirthConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeBiometricsDissimilar;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $documentCompleteAndLegible;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $tamperingSignalsCheck;
}