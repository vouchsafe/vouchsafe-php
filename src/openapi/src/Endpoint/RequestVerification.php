<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class RequestVerification extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Request a new verification.
     * Provide the user's email and the ID of one of your verification flows to send them through.
     * Vouchsafe will respond with:
     * - a URL to redirect to the user to
     * - a unique ID for you to track the verification
     * If you have enabled "On request creation" emails in your flow, this also sends them an email.
     * You can optionally provide more information/claims about the user, like their name, date of birth and address. Any that are provided will be checked against evidence the user gives.
     * If you do provide additional information about your user, you should let them know the information you are expecting them to verify. This helps prevent users getting stuck when the evidence they have does not match what you have provided.
     * #### Existing verifications
     * If a user already has an in progress verification for the same email address and flow, a new verification is not created. To start a new verification for that user in the same flow, first cancel their existing verification using the [CancelVerification](https://docs.vouchsafe.id/api/v1/cancel-verification) endpoint.
     * #### Expiry
     * Verifications expire after the window configured on your flow (default: **7 days** from creation). Once expired, the verification link stops working and the verification will show as **Expired** in your dashboard.
     * v
     * You can override the expiry for a specific verification using the `expires_at` field. Provide an **ISO 8601 timestamp** (e.g. `2025-08-08T12:00:00Z`).
     * **Recommendation:** If you use this field, make sure the window is long enough for the user to receive and complete the verification - we recommend **at least 1 day**. Otherwise, omit `expires_at` and the default flow expiry window will be used.
     * > This endpoint supports sandbox mode. [See how sandbox mode works](https://docs.vouchsafe.id/sandbox).
     * @param \Vouchsafe\OpenAPI\Model\RequestVerificationInput $requestBody
     */
    public function __construct(\Vouchsafe\OpenAPI\Model\RequestVerificationInput $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Vouchsafe\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/verifications';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Vouchsafe\OpenAPI\Model\RequestVerificationInput) {
            return [['Content-Type' => ['application/json']], \Vouchsafe\OpenAPI\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Vouchsafe\OpenAPI\Exception\RequestVerificationBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\RequestVerificationUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\RequestVerificationForbiddenException
     * @throws \Vouchsafe\OpenAPI\Exception\RequestVerificationUnprocessableEntityException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\RequestVerificationResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\RequestVerificationResponse', 'json');
        }
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\RequestVerificationResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\RequestVerificationBadRequestException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\RequestVerificationUnauthorizedException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\RequestVerificationForbiddenException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\RequestVerificationUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        throw new \Vouchsafe\OpenAPI\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearerAuth']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}