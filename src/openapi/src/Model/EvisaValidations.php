<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaValidations
{
    /**
     * @var EvisaExistsResult
     */
    public EvisaExistsResult $evisaExists;
    /**
     * @var EvisaRequiredFieldsExtractedResult
     */
    public EvisaRequiredFieldsExtractedResult $requiredFieldsExtracted;
    /**
     * @var EvisaStartedResult
     */
    public EvisaStartedResult $evisaStarted;
    /**
     * @var EvisaNotExpiredResult
     */
    public EvisaNotExpiredResult $evisaNotExpired;
}