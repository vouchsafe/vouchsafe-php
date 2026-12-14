<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaExistsResult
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