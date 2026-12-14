<?php

namespace Vouchsafe\OpenAPI\Model;

class BankAccountDetailsApi
{
    /**
     * First name, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $firstName;
    /**
     * Last name, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * Bank name, if available. Otherwise null.
     *
     * @var string|null
     */
    public ?string $bankName;
    /**
     * Account type, if available. Otherwise null.
     *
     * @var string|null
     */
    public ?string $accountType;
    /**
     * Transaction summary and metadata, if available. Otherwise null.
     *
     * @var BankAccountDetailsApiTransactionData|null
     */
    public ?BankAccountDetailsApiTransactionData $transactionData;
}