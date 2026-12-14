<?php

namespace Vouchsafe\OpenAPI\Model;

class BankAccountEvidenceItemApi
{
    /**
     * A submitted bank account evidence.
     *
     * @var string
     */
    public string $step;
    /**
     * The overall outcome of the bank account submission.
     *
     * @var string
     */
    public string $outcome;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * ISO 8601 timestamp for when this evidence attempt was started.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * @var BankAccountDetailsApi
     */
    public BankAccountDetailsApi $extractedDetails;
    /**
     * @var BankAccountValidationsApi
     */
    public BankAccountValidationsApi $validations;
}