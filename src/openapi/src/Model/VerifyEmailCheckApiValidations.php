<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VerifyEmailCheckApiValidations implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Present only when the email address has been verified.
     * Otherwise undefined.
     *
     * @var VerifyEmailCheckApiValidationsEmailVerified
     */
    public VerifyEmailCheckApiValidationsEmailVerified $emailVerified;
    public function definedProperties(): array
    {
        return ['emailVerified' => 'email_verified'];
    }
}