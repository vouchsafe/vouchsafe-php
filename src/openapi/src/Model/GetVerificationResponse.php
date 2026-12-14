<?php

namespace Vouchsafe\OpenAPI\Model;

class GetVerificationResponse
{
    /**
     * Unique ID for tracking a verification session over time.
     *
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $status;
    /**
     * When it was originally requested or begun.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * When the personal data for this verification was erased to fulfil an erasure request, or `null`
     * if it has not been erased. The status and timestamps are retained, but personal data fields
     * (`claim_details`, check `extracted_details`, artefacts and enrichments) will be empty once erased.
     *
     * @var string|null
     */
    public ?string $erasedAt;
    /**
     * Email of the operator who erased the personal data, or `null` if it has not been erased.
     *
     * @var string|null
     */
    public ?string $erasedBy;
    /**
     * When the user will stop getting reminders.
     *
     * @var string
     */
    public string $expiresAt;
    /**
     * The originally supplied email address.
     *
     * @var string|null
     */
    public ?string $email;
    /**
     * Where to send the user once verified. If null, the verification flow default will be used.
     *
     * @var string|null
     */
    public ?string $redirectUrl;
    /**
     * Where to send the user once they've submitted but aren't verified yet. If null, the verification flow default will be used.
     *
     * @var string|null
     */
    public ?string $pendingRedirectUrl;
    /**
     * Where to send the user if they're refused or blocked. If null, the verification flow default will be used.
     *
     * @var string|null
     */
    public ?string $failureRedirectUrl;
    /**
     * The verification flow it belongs to.
     *
     * @var string|null
     */
    public ?string $flowId;
    /**
     * To be deprecated - Use flow_id instead.
     *
     * @var string|null
     */
    public ?string $workflowId;
    /**
     * An identifier from your own systems, to avoid needing to store Vouchsafe's own ID Provided at request time.
     *
     * @var string|null
     */
    public ?string $externalId;
    /**
     * @var string
     */
    public string $identityProfile;
    /**
     * @var ClaimDetails
     */
    public ClaimDetails $claimDetails;
    /**
     * The evidence collected and validated.
     *
     * @var list<VideoSelfieCheckApi>|list<VerifyEmailCheckApi>|list<VerifyPhoneNumberCheckApi>|list<ReviewUserCheckApi>|list<PhotoIdEvidenceItemApi>|list<SupportingDocumentEvidenceItemApi>|list<BankAccountEvidenceItemApi>|list<EvisaEvidenceItemApi>|list<RefereeEvidenceItemApi>|list<StepIdentityDigitalIdApi>|list<StepIdentityPhotoIdApi>|list<StepIdentityVouchApi>|list<StepAddressDigitalIdApi>|list<StepAddressCreditReferenceAgencyApi>|list<StepAddressSupportingDocumentApi>
     */
    public array $checks;
    /**
     * The enrichments performed on the verification.
     *
     * @var list<AmlCheckApi>|list<OfaCheckApi>|list<RadarCheckApi>
     */
    public array $enrichments;
    /**
     * UK DVS trust framework certified check details. Only present for certified (Right to Work, Right to Rent, DBS) verifications.
     *
     * @var CertifiedDetails
     */
    public CertifiedDetails $certifiedDetails;
}