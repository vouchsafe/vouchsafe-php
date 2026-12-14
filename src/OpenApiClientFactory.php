<?php
namespace Vouchsafe;

final class OpenApiClientFactory
{
    public static function make($baseUri, $bearerToken = null)
    {
        $httpClient = \Symfony\Component\HttpClient\HttpClient::create(
            $bearerToken ? ['auth_bearer' => (string) $bearerToken] : []
        );

        return \Vouchsafe\OpenAPI\Client::create(
            $httpClient,
            [new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient($baseUri)],
            [],
            false // skip the generated default server plugin; $baseUri is applied above
        );
    }
}
