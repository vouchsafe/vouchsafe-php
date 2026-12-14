<?php

namespace Vouchsafe\OpenAPI\Model;

class BankAccountValidationsApi
{
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $requiredFieldsExtracted;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $hasRecentTransactions;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $nonZeroBalance;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $namesConsistent;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $refereeBiometricsDissimilar;
}