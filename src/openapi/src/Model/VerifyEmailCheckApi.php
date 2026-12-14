<?php

namespace Vouchsafe\OpenAPI\Model;

class VerifyEmailCheckApi
{
    /**
     * An email verification (in progress or confirmed), if enabled.
     *
     * @var string
     */
    public string $step;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * Validations performed on the email address.
     *
     * @var VerifyEmailCheckApiValidations
     */
    public VerifyEmailCheckApiValidations $validations;
}