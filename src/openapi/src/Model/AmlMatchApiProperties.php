<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class AmlMatchApiProperties implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Country of birth of the entity.
     *
     * @var string|list<string>
     */
    public $birthCountry;
    /**
     * Place of birth of the entity.
     *
     * @var string|list<string>
     */
    public $birthPlace;
    /**
     * Date of birth of the entity.
     *
     * @var string
     */
    public string $birthDate;
    /**
     * Known positions or roles held by the entity.
     *
     * @var string|list<string>
     */
    public $position;
    /**
     * Countries associated with the entity.
     *
     * @var string|list<string>
     */
    public $country;
    /**
     * Freeform notes associated with the entity.
     *
     * @var string|list<string>
     */
    public $notes;
    public function definedProperties(): array
    {
        return ['birthCountry' => 'birth_country', 'birthPlace' => 'birth_place', 'birthDate' => 'birth_date', 'position' => 'position', 'country' => 'country', 'notes' => 'notes'];
    }
}