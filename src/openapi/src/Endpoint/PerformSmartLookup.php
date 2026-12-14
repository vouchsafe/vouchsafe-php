<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class PerformSmartLookup extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Run quick [background checks](https://help.vouchsafe.id/en/articles/11075009-how-background-checks-work) on a user's details.
     * Provide the user's details and the check(s) to run and receive the report.
     * First line of address should be taken from the results returned by the [`GET /postcode` endpoint](https://docs.vouchsafe.id/api/v1/search-postcode).
     * The supported checks are:
     *   - `CreditBureau` checking credit reference agency data, plus public data like the electoral roll
     *   - `OnlineFootprint` checking against public traces of the user's online activity
     *   - `AML` checking international sanctions database, watchlists and other lists of high-risk people
     * ### Caching and billing
     * To make it easier to test and demo, if you run the same smart lookup query within four hours, your results will be cached and you will not be charged again.
     * The `billable` field in the response body indicates whether tokens were charged for this call.
     * > This endpoint supports sandbox mode. [See how sandbox mode works](https://help.vouchsafe.id/en/articles/11979598-how-does-sandbox-mode-work).
     * @param \Vouchsafe\OpenAPI\Model\SmartLookupInput $requestBody
     */
    public function __construct(\Vouchsafe\OpenAPI\Model\SmartLookupInput $requestBody)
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
        return '/smart-lookups';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Vouchsafe\OpenAPI\Model\SmartLookupInput) {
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
     * @throws \Vouchsafe\OpenAPI\Exception\PerformSmartLookupBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\PerformSmartLookupUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\PerformSmartLookupForbiddenException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\GetSmartLookupResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\GetSmartLookupResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\PerformSmartLookupBadRequestException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\PerformSmartLookupUnauthorizedException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\PerformSmartLookupForbiddenException($this->deserializeResponse($serializer, $body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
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