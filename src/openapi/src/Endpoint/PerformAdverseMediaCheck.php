<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class PerformAdverseMediaCheck extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * **Experimental (beta):** This is a new endpoint. The interface or behaviour may change without notice.
     * Screen an individual against recent news coverage for adverse or negative reporting.
     * Each article returned by the search is scored from 0–100 by our AI screening model. Articles at or above the threshold are returned as `strong_matches` and cause the overall `status` to be `FAIL`.
     * All articles found are also returned in `all_results` for audit purposes, including those that scored below the threshold.
     * Providing a `location` is strongly recommended: it significantly improves search precision and reduces false positives for common names.
     * @param \Vouchsafe\OpenAPI\Model\AdverseMediaInput $requestBody
     */
    public function __construct(\Vouchsafe\OpenAPI\Model\AdverseMediaInput $requestBody)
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
        return '/adverse-media';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Vouchsafe\OpenAPI\Model\AdverseMediaInput) {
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
     * @throws \Vouchsafe\OpenAPI\Exception\PerformAdverseMediaCheckBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\PerformAdverseMediaCheckUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\AdverseMediaResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\AdverseMediaResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\PerformAdverseMediaCheckBadRequestException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\PerformAdverseMediaCheckUnauthorizedException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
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