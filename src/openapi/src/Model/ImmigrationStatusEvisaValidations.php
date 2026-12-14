<?php

namespace Vouchsafe\OpenAPI\Model;

class ImmigrationStatusEvisaValidations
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
     * @var ImmigrationStatusEvisaStartedResult
     */
    public ImmigrationStatusEvisaStartedResult $evisaStarted;
    /**
     * @var ImmigrationStatusEvisaNotExpiredResult
     */
    public ImmigrationStatusEvisaNotExpiredResult $evisaNotExpired;
}