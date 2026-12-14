<?php

namespace Vouchsafe\OpenAPI\Model;

class TamperingSignalsCheckResult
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