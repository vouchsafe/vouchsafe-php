<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class ToggleAlerts extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Toggle ongoing monitoring for an account.
     * Enable or disable AML/sanctions screening for an existing account.
     * > This endpoint supports sandbox mode. [See how sandbox mode works](https://docs.vouchsafe.id/sandbox).
     * @param string $id The account ID (SmartLookup ID)
     * @param \Vouchsafe\OpenAPI\Model\ToggleAlertsInput $requestBody
     */
    public function __construct(string $id, \Vouchsafe\OpenAPI\Model\ToggleAlertsInput $requestBody)
    {
        $this->id = $id;
        $this->body = $requestBody;
    }
    use \Vouchsafe\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/alerts/accounts/{id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Vouchsafe\OpenAPI\Model\ToggleAlertsInput) {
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
     * @throws \Vouchsafe\OpenAPI\Exception\ToggleAlertsBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\ToggleAlertsUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\ToggleAlertsForbiddenException
     * @throws \Vouchsafe\OpenAPI\Exception\ToggleAlertsNotFoundException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\ToggleAlertsResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ToggleAlertsResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\ToggleAlertsBadRequestException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\ToggleAlertsUnauthorizedException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\ToggleAlertsForbiddenException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\ToggleAlertsNotFoundException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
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