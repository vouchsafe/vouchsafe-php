<?php

namespace Vouchsafe\OpenAPI\Model;

class FailTamperingErrorCode
{
    /**
     * @var string
     */
    public string $status;
    /**
     * @var list<string>|list<string>|list<string>|list<string>|list<string>|list<string>|list<string>|list<string>|list<string>
     */
    public array $failedReasons;
}