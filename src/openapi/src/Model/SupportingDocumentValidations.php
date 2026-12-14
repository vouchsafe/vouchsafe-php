<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentValidations
{
    /**
     * @var RequiredFieldsExtractedResult
     */
    public RequiredFieldsExtractedResult $requiredFieldsExtracted;
    /**
     * @var CategoryMatchResult
     */
    public CategoryMatchResult $categoryMatch;
    /**
     * @var DocumentAgeValidResult
     */
    public DocumentAgeValidResult $documentAgeValid;
    /**
     * @var DocumentCompleteAndLegibleResult
     */
    public DocumentCompleteAndLegibleResult $documentCompleteAndLegible;
    /**
     * @var TamperingSignalsCheckResult
     */
    public TamperingSignalsCheckResult $tamperingSignalsCheck;
}