<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaValidationsApi
{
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
    /**
     * Whether the eVisa photo matches the video selfie (with score).
     *
     * @var EvisaValidationsApiFaceMatch
     */
    public EvisaValidationsApiFaceMatch $faceMatch;
}