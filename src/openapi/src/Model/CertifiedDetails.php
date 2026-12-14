<?php

namespace Vouchsafe\OpenAPI\Model;

class CertifiedDetails
{
    /**
     * @var string
     */
    public string $checkType;
    /**
     * Whether the configured identity profile has been met: "met", "pending", "not_met", or "review" (trial account, for evaluation purposes only).
     *
     * @var string
     */
    public string $identityProfileState;
    /**
     * Whether the check was conducted in accordance with the relevant Supplementary Code.
     *
     * @var bool
     */
    public bool $supplementaryCodeCompliant;
    /**
     * The version of the UK DVS trust framework Vouchsafe was certified against at the time of the check.
     *
     * @var string
     */
    public string $trustFrameworkVersion;
    /**
     * Whether the identity verification step has been completed.
     *
     * @var bool
     */
    public bool $identityVerified;
    /**
     * When the identity check was carried out. Only present when identity_verified is true.
     *
     * @var string
     */
    public string $dateOfIdentityCheck;
    /**
     * Whether the address was verified. Only present for DBS verifications.
     *
     * @var bool
     */
    public bool $addressVerified;
    /**
     * When the address check used for this compliance assessment was carried out. Only present when address_verified is true.
     *
     * @var string
     */
    public string $dateOfAddressCheck;
    /**
     * The entity that checked the evidence.
     *
     * @var string
     */
    public string $evidenceCheckedBy;
    /**
     * Whether Vouchsafe was registered to the UK digital identity services register at the time of the check.
     *
     * @var bool
     */
    public bool $registrationConfirmed;
    /**
     * Vouchsafe's entry on the UK digital identity services register.
     *
     * @var string
     */
    public string $registrationEntry;
}