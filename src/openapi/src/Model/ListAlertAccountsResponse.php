<?php

namespace Vouchsafe\OpenAPI\Model;

class ListAlertAccountsResponse
{
    /**
     * @var list<AlertAccountResponse>
     */
    public array $accounts;
    /**
     * @var string|null
     */
    public ?string $nextCursor;
}