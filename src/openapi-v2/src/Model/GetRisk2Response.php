<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class GetRisk2Response
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * Unique identifier for this risk assessment.
     *
     * @var string
     */
    protected $id;
    /**
     * The `acc_` ID of the account the check ran on, or `null` for checks made without one.
     *
     * @var string|null
     */
    protected $account;
    /**
     * The team that performed this assessment.
     *
     * @var string
     */
    protected $teamId;
    /**
     * The optional enrichment checks that were requested alongside Radar.
     *
     * @var list<string>
     */
    protected $enrichments;
    /**
     * @var string
     */
    protected $firstName;
    /**
     * @var string
     */
    protected $lastName;
    /**
     * The address that was submitted, or null if none was provided.
     *
     * @var GetRisk2ResponseAddress|null
     */
    protected $address;
    /**
     * Date of birth in YYYY-MM-DD format.
     *
     * @var string
     */
    protected $dateOfBirth;
    /**
     * Email address used as the primary Radar matching key.
     *
     * @var string
     */
    protected $email;
    /**
     * @var string
     */
    protected $phone;
    /**
     * Risk score from 0 (highest risk) to 100 (lowest risk).
     * Derived from the weighted sum of trust and fraud signals detected.
     *
     * @var float
     */
    protected $riskScore;
    /**
     * @var string
     */
    protected $recommendation;
    /**
     * Signals that contributed positively to the risk score.
     *
     * @var list<string>
     */
    protected $trustSignals;
    /**
     * Signals that contributed negatively to the risk score.
     *
     * @var list<string>
     */
    protected $fraudSignals;
    /**
     * @var Risk2EnrichmentReports
     */
    protected $enrichmentReports;
    /**
     * @var Risk2Metadata
     */
    protected $metadata;
    /**
     * Whether the check consumed billable credits.
     *
     * @var bool
     */
    protected $billable;
    /**
     * When ongoing AML monitoring was enabled (ISO 8601), or `null` if not active. See [Alerts API](https://docs.vouchsafe.id/api/v1/toggle-alerts).
     *
     * @var string|null
     */
    protected $alertsEnabledAt;
    /**
     * ISO 8601 timestamp of when this risk assessment was created.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Unique identifier for this risk assessment.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * Unique identifier for this risk assessment.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The `acc_` ID of the account the check ran on, or `null` for checks made without one.
     *
     * @return string|null
     */
    public function getAccount(): ?string
    {
        return $this->account;
    }
    /**
     * The `acc_` ID of the account the check ran on, or `null` for checks made without one.
     *
     * @param string|null $account
     *
     * @return self
     */
    public function setAccount(?string $account): self
    {
        $this->initialized['account'] = true;
        $this->account = $account;
        return $this;
    }
    /**
     * The team that performed this assessment.
     *
     * @return string
     */
    public function getTeamId(): string
    {
        return $this->teamId;
    }
    /**
     * The team that performed this assessment.
     *
     * @param string $teamId
     *
     * @return self
     */
    public function setTeamId(string $teamId): self
    {
        $this->initialized['teamId'] = true;
        $this->teamId = $teamId;
        return $this;
    }
    /**
     * The optional enrichment checks that were requested alongside Radar.
     *
     * @return list<string>
     */
    public function getEnrichments(): array
    {
        return $this->enrichments;
    }
    /**
     * The optional enrichment checks that were requested alongside Radar.
     *
     * @param list<string> $enrichments
     *
     * @return self
     */
    public function setEnrichments(array $enrichments): self
    {
        $this->initialized['enrichments'] = true;
        $this->enrichments = $enrichments;
        return $this;
    }
    /**
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * @param string $firstName
     *
     * @return self
     */
    public function setFirstName(string $firstName): self
    {
        $this->initialized['firstName'] = true;
        $this->firstName = $firstName;
        return $this;
    }
    /**
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * @param string $lastName
     *
     * @return self
     */
    public function setLastName(string $lastName): self
    {
        $this->initialized['lastName'] = true;
        $this->lastName = $lastName;
        return $this;
    }
    /**
     * The address that was submitted, or null if none was provided.
     *
     * @return GetRisk2ResponseAddress|null
     */
    public function getAddress(): ?GetRisk2ResponseAddress
    {
        return $this->address;
    }
    /**
     * The address that was submitted, or null if none was provided.
     *
     * @param GetRisk2ResponseAddress|null $address
     *
     * @return self
     */
    public function setAddress(?GetRisk2ResponseAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * Date of birth in YYYY-MM-DD format.
     *
     * @return string
     */
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    /**
     * Date of birth in YYYY-MM-DD format.
     *
     * @param string $dateOfBirth
     *
     * @return self
     */
    public function setDateOfBirth(string $dateOfBirth): self
    {
        $this->initialized['dateOfBirth'] = true;
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }
    /**
     * Email address used as the primary Radar matching key.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
    /**
     * Email address used as the primary Radar matching key.
     *
     * @param string $email
     *
     * @return self
     */
    public function setEmail(string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }
    /**
     * @param string $phone
     *
     * @return self
     */
    public function setPhone(string $phone): self
    {
        $this->initialized['phone'] = true;
        $this->phone = $phone;
        return $this;
    }
    /**
     * Risk score from 0 (highest risk) to 100 (lowest risk).
     * Derived from the weighted sum of trust and fraud signals detected.
     *
     * @return float
     */
    public function getRiskScore(): float
    {
        return $this->riskScore;
    }
    /**
    * Risk score from 0 (highest risk) to 100 (lowest risk).
    Derived from the weighted sum of trust and fraud signals detected.
    *
    * @param float $riskScore
    *
    * @return self
    */
    public function setRiskScore(float $riskScore): self
    {
        $this->initialized['riskScore'] = true;
        $this->riskScore = $riskScore;
        return $this;
    }
    /**
     * @return string
     */
    public function getRecommendation(): string
    {
        return $this->recommendation;
    }
    /**
     * @param string $recommendation
     *
     * @return self
     */
    public function setRecommendation(string $recommendation): self
    {
        $this->initialized['recommendation'] = true;
        $this->recommendation = $recommendation;
        return $this;
    }
    /**
     * Signals that contributed positively to the risk score.
     *
     * @return list<string>
     */
    public function getTrustSignals(): array
    {
        return $this->trustSignals;
    }
    /**
     * Signals that contributed positively to the risk score.
     *
     * @param list<string> $trustSignals
     *
     * @return self
     */
    public function setTrustSignals(array $trustSignals): self
    {
        $this->initialized['trustSignals'] = true;
        $this->trustSignals = $trustSignals;
        return $this;
    }
    /**
     * Signals that contributed negatively to the risk score.
     *
     * @return list<string>
     */
    public function getFraudSignals(): array
    {
        return $this->fraudSignals;
    }
    /**
     * Signals that contributed negatively to the risk score.
     *
     * @param list<string> $fraudSignals
     *
     * @return self
     */
    public function setFraudSignals(array $fraudSignals): self
    {
        $this->initialized['fraudSignals'] = true;
        $this->fraudSignals = $fraudSignals;
        return $this;
    }
    /**
     * @return Risk2EnrichmentReports
     */
    public function getEnrichmentReports(): Risk2EnrichmentReports
    {
        return $this->enrichmentReports;
    }
    /**
     * @param Risk2EnrichmentReports $enrichmentReports
     *
     * @return self
     */
    public function setEnrichmentReports(Risk2EnrichmentReports $enrichmentReports): self
    {
        $this->initialized['enrichmentReports'] = true;
        $this->enrichmentReports = $enrichmentReports;
        return $this;
    }
    /**
     * @return Risk2Metadata
     */
    public function getMetadata(): Risk2Metadata
    {
        return $this->metadata;
    }
    /**
     * @param Risk2Metadata $metadata
     *
     * @return self
     */
    public function setMetadata(Risk2Metadata $metadata): self
    {
        $this->initialized['metadata'] = true;
        $this->metadata = $metadata;
        return $this;
    }
    /**
     * Whether the check consumed billable credits.
     *
     * @return bool
     */
    public function getBillable(): bool
    {
        return $this->billable;
    }
    /**
     * Whether the check consumed billable credits.
     *
     * @param bool $billable
     *
     * @return self
     */
    public function setBillable(bool $billable): self
    {
        $this->initialized['billable'] = true;
        $this->billable = $billable;
        return $this;
    }
    /**
     * When ongoing AML monitoring was enabled (ISO 8601), or `null` if not active. See [Alerts API](https://docs.vouchsafe.id/api/v1/toggle-alerts).
     *
     * @return string|null
     */
    public function getAlertsEnabledAt(): ?string
    {
        return $this->alertsEnabledAt;
    }
    /**
     * When ongoing AML monitoring was enabled (ISO 8601), or `null` if not active. See [Alerts API](https://docs.vouchsafe.id/api/v1/toggle-alerts).
     *
     * @param string|null $alertsEnabledAt
     *
     * @return self
     */
    public function setAlertsEnabledAt(?string $alertsEnabledAt): self
    {
        $this->initialized['alertsEnabledAt'] = true;
        $this->alertsEnabledAt = $alertsEnabledAt;
        return $this;
    }
    /**
     * ISO 8601 timestamp of when this risk assessment was created.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * ISO 8601 timestamp of when this risk assessment was created.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
}