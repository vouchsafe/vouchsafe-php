<?php

namespace Vouchsafe\OpenAPI\Model;

class DigitalIdValidationsApi
{
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $namesConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $hasNotExpired;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $evisaExists;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $requiredFieldsExtracted;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $evisaStarted;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $evisaNotExpired;
}