<?php
namespace Vouchsafe;

use Vouchsafe\OpenAPI\V2\Resource\Api;

/**
 * The Venne API, e.g. $venne->risk->check(...) or $venne->accounts->list(). Pin v1 with $venne->v1().
 *
 * @mixin Api
 */
final class Venne
{
  private VouchsafeClient $client;
  private Api $api;

  /** Takes the same options as VouchsafeClient: client_id, client_secret, and optionally base_url */
  public function __construct(array $opts)
  {
    $this->client = new VouchsafeClient($opts);
    $this->api = new Api(fn () => $this->client->v2());
  }

  public function __get(string $name)
  {
    return $this->api->$name;
  }

  /** The generated v1 client, signed in */
  public function v1(): \Vouchsafe\OpenAPI\Client
  {
    return $this->client->v1();
  }
}
