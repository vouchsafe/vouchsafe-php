<?php

namespace Vouchsafe\OpenAPI\V2\Endpoint;

class CheckRisk extends \Vouchsafe\OpenAPI\V2\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\V2\Runtime\Client\Endpoint
{
    /**
     * This is Vouchsafe's headline Risk API.
     *
     * It gives you an instant picture of the identity fraud risk a customer represents, powered by our real-time fraud intelligence network and premium partner data.
     *
     * Pass the information you have about a customer, and Vouchsafe will scan our network for signs that an identity might be stolen, synthetic or otherwise risky, using verification data and shared reports made by other businesses using the platform.
     *
     * You can also run premium `enrichments`:
     *
     * - `OFFICIAL_RECORDS` will look for authoritative evidence of a claimed identity and address in official and semi-official databases from around the world, which you can use as an FCA-compliant eKYC onboarding process.
     * - `ONLINE_FOOTPRINT` will analyse the identity's digital and online history, to determine if it is likely to be legitimate or recently made-up.
     * - `AML` will search over [280 global databases](https://vouchsafe.id/coverage/) of high-risk entities connected to financial or economic crime, including sanctions, watchlists and politically exposed people. It also enrols the person in ongoing monitoring, reported as `alerts_enabled_at`.
     * - `ADVERSE_MEDIA` searches news coverage for reported wrongdoing linked to fraud or financial crime.
     *
     * The more checks you turn on, the more complete the data you send needs to be.
     *
     * This endpoint always returns a `risk_score` between 0 and 100, and a `recommendation` based on that risk, along with extensive metadata so you can explore the discovered trust and risk signals.
     *
     * This endpoint can form the basis of a transaction monitoring or data-driven KYC/AML system.
     *
     * ### Recommendations
     *
     * Our Risk API returns one of three recommendations: `CLEAR`, `REVIEW`, and `REJECT`.
     *
     * ### Face scan
     *
     * Optionally send a `face_scan`: a live selfie or liveness image (JPEG or PNG, up to 10 MB). We'll check it against our fraud intelligence network to see whether the same face has been used under different identities. Without it, face-based checks are skipped.
     *
     * ### Address
     *
     * When the official records enrichment is turned on, a structured `address` is required. This should be taken from the results returned by the [`GET /postcode` endpoint](https://docs.vouchsafe.id/api/v1/search-postcode). See the `address` field below for how to split a flat, building name and street number.
     *
     * ### Sandbox
     *
     * In sandbox mode, `email` picks the recommendation you get back.
     *
     * | `email` | Recommendation |
     * |---|---|
     * | contains `+reject` | `REJECT` |
     * | contains `+review` | `REVIEW` |
     * | anything else | `CLEAR` |
     *
     * The response echoes your input and includes only the enrichments you requested.
     *
     * Requested enrichments are shaped to match the outcome:
     *
     * - CLEAR: all pass
     * - REVIEW: only the last requested enrichment fails
     * - REJECT: all fail
     *
     * To return a record you can open in the sandbox dashboard, use `dwebb@email.com` (`CLEAR`), `jdoe@email.com` (`REVIEW`), or `eroberts@email.com` (`REJECT`).
     * @param \Vouchsafe\OpenAPI\V2\Model\RiskPostBody $requestBody
     */
    public function __construct(\Vouchsafe\OpenAPI\V2\Model\RiskPostBody $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Vouchsafe\OpenAPI\V2\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/risk';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Vouchsafe\OpenAPI\V2\Model\RiskPostBody) {
            $bodyBuilder = new \Http\Message\MultipartStream\MultipartStreamBuilder($streamFactory);
            $formParameters = $serializer->normalize($this->body, 'json');
            $partOptions = ['face_scan' => ['filename' => 'face_scan']];
            foreach ($formParameters as $key => $value) {
                $value = is_int($value) ? (string) $value : $value;
                $value = is_bool($value) ? $value ? 'true' : 'false' : $value;
                if (is_array($value) || $value instanceof \stdClass) {
                    $value = $serializer->serialize((array) $value, 'json');
                }
                $resourceOptions = $partOptions[$key] ?? [];
                if (isset($resourceOptions['filename'])) {
                    $uri = null;
                    if ($value instanceof \Psr\Http\Message\StreamInterface) {
                        $uri = $value->getMetadata('uri');
                    } elseif (is_resource($value)) {
                        $uri = stream_get_meta_data($value)['uri'] ?? null;
                    }
                    if (is_string($uri) && is_file($uri)) {
                        unset($resourceOptions['filename']);
                    }
                }
                $bodyBuilder->addResource($key, $value, $resourceOptions);
            }
            return [['Content-Type' => ['multipart/form-data; boundary="' . ($bodyBuilder->getBoundary() . '"')]], $bodyBuilder->build()];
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
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskBadRequestException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskForbiddenException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskMethodNotAllowedException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskUnprocessableEntityException
     *
     * @return null|\Vouchsafe\OpenAPI\V2\Model\GetRiskResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Vouchsafe\OpenAPI\V2\Model\GetRiskResponse', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\V2\Exception\CheckRiskBadRequestException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\V2\Exception\CheckRiskUnauthorizedException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\V2\Exception\CheckRiskForbiddenException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse', 'json'), $response);
        }
        if (is_null($contentType) === false && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\V2\Exception\CheckRiskMethodNotAllowedException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\V2\Exception\CheckRiskUnprocessableEntityException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}