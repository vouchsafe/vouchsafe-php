<?php

namespace Vouchsafe\OpenAPI\Model;

class FailTamperingErrorCode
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