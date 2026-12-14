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
     * The URL to send the user to once they're verified. If null, the flow's URL is used.
     *
     * @var string|null
     */
    public ?string $redirectUrl;
    /**
     * The URL to send the user to when they've finished but there's no outcome yet, such as when the status is `ReadyForReview`. If null, the flow's URL is used.
     *
     * @var string|null
     */
    public ?string $pendingRedirectUrl;
    /**
     * The URL to send the user to when the verification ends without them being verified, such as when the status is `Refused` or `LockedOut`. Not used for expired verifications. If null, the flow's URL is used.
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
     * @var list<VideoSelfieCheckApi|VerifyEmailCheckApi|VerifyPhoneNumberCheckApi|ReviewUserCheckApi|PhotoIdEvidenceItemApi|SupportingDocumentEvidenceItemApi|BankAccountEvidenceItemApi|EvisaEvidenceItemApi|RefereeEvidenceItemApi|StepIdentityDigitalIdApi|StepIdentityPhotoIdApi|StepIdentityVouchApi|StepAddressDigitalIdApi|StepAddressCreditReferenceAgencyApi|StepAddressSupportingDocumentApi>
     */
    public array $checks;
    /**
     * The enrichments performed on the verification.
     *
     * @var list<AmlCheckApi|OfaCheckApi|RadarCheckApi>
     */
    public array $enrichments;
    /**
     * UK DVS trust framework certified check details. Only present for certified (Right to Work, Right to Rent, DBS) verifications.
     *
     * @var CertifiedDetails
     */
    public CertifiedDetails $certifiedDetails;
}