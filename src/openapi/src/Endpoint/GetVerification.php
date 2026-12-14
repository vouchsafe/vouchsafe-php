<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class GetVerification extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Get a single verification by ID.
     * Returns the latest status, claim details and results for a verification you previously requested.
     * Vouchsafe will respond with:
     * - the verification status and timestamps
     * - the identity claim details (e.g. name, email, phone number)
     * - the list of checks performed (e.g. liveness, photo ID, email verification) including outcomes and validations
     * - results of any background checks (e.g. radar, online footprint analysis, aml sanctions)
     * #### Downloading files (artefacts)
     * Some checks may include an `artefacts` array (for example: face scan or document images).
     * For security reasons, the verification response only contains an `artefact key` — not the file itself.
     * To download an artefact, use:
     * - `GET /artefacts/{artefact_key}`
     * This returns a **time-limited pre-signed URL** which can be used to download the file.
     * #### Erased verifications
     * If the data subject has exercised their right to erasure, the verification's `erased_at`
     * timestamp will be set, and `erased_by` records the operator who ran the erasure. The
     * verification's `status` and timestamps are retained so you keep an audit trail, but all
     * personal data (claim details, extracted document details, artefacts and enrichments) will be
     * empty. Check `erased_at` to distinguish an erased verification from one that simply never
     * collected that data.
     * > This endpoint supports sandbox mode. [See how sandbox mode works](https://docs.vouchsafe.id/sandbox).
     * @param string $id The verification ID returned when you requested it.
     */
    public function __construct(string $id)
    {
        $this->id = $id;
    }
    use \Vouchsafe\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/verifications/{id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Vouchsafe\OpenAPI\Exception\GetVerificationBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\GetVerificationUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\GetVerificationNotFoundException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\GetVerificationResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\GetVerificationResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetVerificationBadRequestException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetVerificationUnauthorizedException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetVerificationNotFoundException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        throw new \Vouchsafe\OpenAPI\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearerAuth']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \Vouchsafe\OpenAPI\Model\GetVerificationResponse::class;
    }
}