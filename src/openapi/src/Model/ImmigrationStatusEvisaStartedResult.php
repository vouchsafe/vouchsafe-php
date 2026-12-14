<?php

namespace Vouchsafe\OpenAPI\Model;

class ImmigrationStatusEvisaStartedResult
{
    /**
     * @var string
     */
    public string $status;
    /**
     * @var list<string>
     */
    public array $failedReasons;
}