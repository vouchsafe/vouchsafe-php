<?php

namespace Vouchsafe\OpenAPI\Model;

class VerifyPhoneNumberCheckApi
{
    /**
     * A phone number verification (in progress or confirmed), if configured.
     *
     * @var string
     */
    public string $step;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * Validations performed on the phone number.
     *
     * @var VerifyPhoneNumberCheckApiValidations
     */
    public VerifyPhoneNumberCheckApiValidations $validations;
}