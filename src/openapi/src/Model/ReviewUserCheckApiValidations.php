<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ReviewUserCheckApiValidations implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeConfirmedPhoto;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeConfirmedDateOfBirth;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeConfirmedName;
    public function definedProperties(): array
    {
        return ['refereeConfirmedPhoto' => 'referee_confirmed_photo', 'refereeConfirmedDateOfBirth' => 'referee_confirmed_date_of_birth', 'refereeConfirmedName' => 'referee_confirmed_name'];
    }
}