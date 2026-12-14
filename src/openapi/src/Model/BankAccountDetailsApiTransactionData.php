<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class BankAccountDetailsApiTransactionData implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var float
     */
    public float $count;
    /**
     * @var string
     */
    public string $lastDate;
    /**
     * @var string
     */
    public string $earliestDate;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'lastDate' => 'last_date', 'earliestDate' => 'earliest_date'];
    }
}