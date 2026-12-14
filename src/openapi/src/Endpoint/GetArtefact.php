<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class GetArtefact extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    protected $artefact_key;
    /**
     * Get an artefact download link.
     * For security reasons, other endpoints (e.g. `GET /verifications/{id}`) may return only an `artefact_key`.
     * Use this endpoint to exchange that key for a **time-limited pre-signed URL** that can be used
     * to download the file.
     * You may also pass a **verification ID** in place of an artefact key. In that case
     * Vouchsafe returns a pre-signed URL to that verification's downloadable **PDF report**.
     * Reports are only available for fully-decided verifications (`Verified`, `ManuallyReviewed`, `Refused`, or `Blocked`); any other state returns
     * `409 Report not available`.
     * Vouchsafe will respond with:
     * - the requested `artefact_key`
     * - a `download_url` (pre-signed and time-limited)
     * - an `expires_at` timestamp (ISO 8601, UTC)
     * **Note:** The `download_url` will stop working after `expires_at`.
     * If it expires, request a new URL using this endpoint.
     * @param string $artefactKey
     */
    public function __construct(string $artefactKey)
    {
        $this->artefact_key = $artefactKey;
    }
    use \Vouchsafe\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{artefact_key}'], [rawurlencode($this->artefact_key)], '/artefacts/{artefact_key}');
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
     * @throws \Vouchsafe\OpenAPI\Exception\GetArtefactBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\GetArtefactUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\GetArtefactNotFoundException
     * @throws \Vouchsafe\OpenAPI\Exception\GetArtefactConflictException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\GetArtefactsResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\GetArtefactsResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetArtefactBadRequestException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetArtefactUnauthorizedException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetArtefactNotFoundException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\GetArtefactConflictException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        throw new \Vouchsafe\OpenAPI\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \Vouchsafe\OpenAPI\Model\GetArtefactsResponse::class;
    }
}