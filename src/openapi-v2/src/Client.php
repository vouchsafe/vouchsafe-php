<?php

namespace Vouchsafe\OpenAPI\V2;

class Client extends \Vouchsafe\OpenAPI\V2\Runtime\Client\Client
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskBadRequestException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskForbiddenException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskMethodNotAllowedException
     * @throws \Vouchsafe\OpenAPI\V2\Exception\CheckRiskUnprocessableEntityException
     *
     * @return ($fetch is 'object' ? null|\Vouchsafe\OpenAPI\V2\Model\GetRiskResponse : \Psr\Http\Message\ResponseInterface)
     */
    public function checkRisk(\Vouchsafe\OpenAPI\V2\Model\RiskPostBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Vouchsafe\OpenAPI\V2\Endpoint\CheckRisk($requestBody), $fetch);
    }
    public static function create($httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Http\Discovery\Psr18ClientDiscovery::find();
        }
        if ($applyServerPlugins) {
            $uri = \Http\Discovery\Psr17FactoryDiscovery::findUriFactory()->createUri('https://app.vouchsafe.id/api/v2');
            $plugins[] = new \Http\Client\Common\Plugin\AddHostPlugin($uri);
            $plugins[] = new \Http\Client\Common\Plugin\AddPathPlugin($uri);
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        $httpClient = new \Http\Client\Common\PluginClient($httpClient, $plugins);
        $requestFactory = \Http\Discovery\Psr17FactoryDiscovery::findRequestFactory();
        $streamFactory = \Http\Discovery\Psr17FactoryDiscovery::findStreamFactory();
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Vouchsafe\OpenAPI\V2\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Vouchsafe\OpenAPI\V2\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $requestFactory, $serializer, $streamFactory);
    }
}