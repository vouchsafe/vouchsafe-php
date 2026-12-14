<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaNotExpiredResult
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