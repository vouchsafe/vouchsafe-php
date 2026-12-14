<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaConditionsSuccess
{
    /**
     * @var bool
     */
    public bool $extractionSuccess;
    /**
     * @var string|null
     */
    public ?string $maxWeeklyHours;
    /**
     * @var string|null
     */
    public ?string $noSelfEmployment;
}