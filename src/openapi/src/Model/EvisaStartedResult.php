<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaStartedResult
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