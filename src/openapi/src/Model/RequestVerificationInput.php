<?php

namespace Vouchsafe\OpenAPI\Model;

class RequestVerificationInput
{
    /**
     * The user's email address.
     *
     * @var string
     */
    public string $email;
    /**
     * The user's first name, if you have it.
     *
     * @var string
     */
    public string $firstName;
    /**
     * The user's last name, if you have it.
     *
     * @var string
     */
    public string $lastName;
    /**
     * @var AddressClaimInput
     */
    public AddressClaimInput $address;
    /**
     * To be deprecated. Use `address` instead.
     *
     * @var string
     */
    public string $streetAddress;
    /**
     * To be deprecated. Use `address` instead.
     *
     * @var string
     */
    public string $postcode;
    /**
     * The user's date of birth, if you have it. Format as YYYY-MM-DD or ISO 8601
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * Which verification flow to use.
     * 
     * Get the flow ID from the URL of the flows page.
     * 
     * For example: `/admin/teams/abc123/flows/[flow_id]`
     * 
     * If not provided, the last published flow is used instead.
     *
     * @var string
     */
    public string $flowId;
    /**
     * To be deprecated - Use flow_id instead.
     *
     * @var string
     */
    public string $workflowId;
    /**
     * An identifier from your own systems, to avoid needing to store Vouchsafe's own ID.
     *
     * @var string
     */
    public string $externalId;
    /**
     * The URL to send the user to once they're verified. Defaults to the flow's URL.
     *
     * @var string
     */
    public string $redirectUrl;
    /**
     * The URL to send the user to when they've finished but there's no outcome yet, such as when the status is `ReadyForReview`. Defaults to the flow's URL.
     *
     * @var string
     */
    public string $pendingRedirectUrl;
    /**
     * The URL to send the user to when the verification ends without them being verified, such as when the status is `Refused` or `LockedOut`. Not used for expired verifications. Defaults to the flow's URL.
     *
     * @var string
     */
    public string $failureRedirectUrl;
    /**
     * When the verification session expires and the user stops getting reminders.
     * 
     * If provided, this overrides the verification flow default. Format as ISO 8601
     *
     * @var string
     */
    public string $expiresAt;
}