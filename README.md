# Vouchsafe PHP

The Vouchsafe PHP library provides convenient, simple access to the Vouchsafe API for applications written in PHP.

## Requirements

PHP 8.4 or better.

## Installation

```
composer require vouchsafe/vouchsafe-php
```

## Usage

The SDK needs a client ID and secret, which is available in the [Vouchsafe dashboard](https://app.vouchsafe.id). Replace the values below:

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use Vouchsafe\VouchsafeClient;

$client = new VouchsafeClient([
  'client_id' => 'YOUR_CLIENT_ID',
  'client_secret' => 'YOUR_SANDBOX_SECRET',
]);

// Request a verification
$res = $client->requestVerification([
  'email' => 'foo@bar.com'
]);

// Responses are returned as decoded JSON arrays
echo $res['id'];
echo $res['url'];
```

### List verifications

```php
$list = $client->listVerifications(['status' => 'InProgress']);
```

### Get a specific verification

```php
$verification = $client->getVerification(['id' => 'abc123']);
```

### List flows

```php
$flows = $client->listFlows();
```

### Verify a photo ID

Extract and validate a photo ID (passport, national ID, driving licence, PASS card, or unfamiliar photo ID), optionally face-matching it against a selfie. Image fields are passed as file paths:

```php
$result = $client->verifyPhotoId([
  'sub_type'     => 'DrivingLicence', // Passport | NationalId | DrivingLicence | PASSCard | UnfamiliarPhotoId
  'front'        => '/path/to/licence-front.jpg',
  'country_code' => 'GB',             // DrivingLicence only
  // 'back'      => '/path/to/back.jpg',   // NationalId only
  // 'face_scan' => '/path/to/selfie.jpg', // Optional selfie to face-match
]);

echo $result['outcome']; // 'pass' or 'fail'
echo $result['extracted_details']['first_name'];
```

### Cancel a verification

Only verifications with a status of `InProgress` can be cancelled. Any other status returns a 409.

```php
$result = $client->cancelVerification(['id' => 'abc123']);
```

### Get a specific flow

```php
$flow = $client->getFlow(['id' => 'flow_123']);
```

### Get an artefact

Some responses only include an `artefact_key`. Exchange it for a download link:

```php
$artefact = $client->getArtefact(['artefact_key' => 'YOUR_ARTEFACT_KEY']);
```

### Perform a smart lookup

`first_name`, `last_name` and `checks` are required:

```php
$result = $client->performSmartLookup([
  'first_name'            => 'Jane',
  'last_name'             => 'Doe',
  'checks'                => ['CreditBureau', 'OnlineFootprint', 'AML'],
  'email'                 => 'jane@example.com',
  'date_of_birth'         => '1990-01-01',
  'first_line_of_address' => '10 Downing Street',
  'postcode'              => 'SW1A 2AA',
  'thresholds'            => ['aml' => 96, 'online_footprint' => 50], // optional: minimum passing scores (0-100); these are the defaults
]);
```

### Search for addresses by postcode

```php
$addresses = $client->searchPostcode(['postcode' => 'SW1A 2AA']);
```

### Verify an eVisa

Check a UK eVisa with a Home Office share code. `sub_type` is `ImmigrationStatus`, `RightToWork` or `RightToRent`, and each needs different `payload` fields:

- `ImmigrationStatus`: `reason`, `job_title`, `company_name`, `date_of_birth`, `share_code`
- `RightToWork`: `company_name`, `date_of_birth`, `share_code`
- `RightToRent`: `role`, `company_name`, `date_of_birth`, `share_code`

```php
$result = $client->verifyEvisa([
  'sub_type' => 'RightToWork',
  'payload'  => [
    'company_name'  => 'Acme Ltd',
    'date_of_birth' => '1996-01-01',
    'share_code'    => 'PASS12345',
  ],
]);
```

### Verify a supporting document

Extract and validate a supporting document such as a bank statement or utility bill. The file is passed as a path, under the key `filePath`:

```php
$result = $client->verifySupportingDocument([
  'filePath'                => '/path/to/bank-statement.pdf', // PDF, JPG or PNG
  'sub_type'                => 'BankStatement',               // e.g. BankStatement, UtilityBill, Payslip
  'minimum_document_length' => 3,                             // optional: documents older than this many months fail the age check
]);
```

### Check identity risk

Get an instant identity-fraud risk assessment, with a `risk_score` from 0 to 100 and a `CLEAR`, `REVIEW` or `REJECT` recommendation. `first_name`, `last_name`, `email` and `date_of_birth` are required:

```php
$result = $client->checkRisk([
  'first_name'    => 'David',
  'last_name'     => 'Webb',
  'email'         => 'dwebb@example.com',
  'date_of_birth' => '1996-12-12',
  'enrichments'   => ['OFFICIAL_RECORDS', 'AML'], // optional
  'address'       => [                           // optional
    'residence_number' => '221B',
    'street'           => 'Baker Street',
    'city'             => 'London',
    'postcode'         => 'NW1 6XE',
    'country_code'     => 'GB',
  ],
  'face_scan'     => '/path/to/selfie.jpg',      // optional
]);
```

In sandbox mode, `last_name` picks the result: `Webb` returns `CLEAR`, `Doe` returns `REVIEW` and `Roberts` returns `REJECT`.

### Sandbox mode

Use a sandbox rather than a live client secret to activate [sandbox mode](https://help.vouchsafe.id/en/articles/11979598-how-does-sandbox-mode-work) on methods that support it.

### Re-authentication

The client will automatically cache your access token and insert it into every request, and fetch a new one shortly before it expires.

### Use one client instance

For best performance, you should create one client per request/process.

The client caches the access token in memory for the life of that process.

If you run multiple instances of your app, each instance can authenticate on its own and cache its own access token.

### Handling errors

How errors are reported depends on the method.

**These methods return the API's error body as an array instead of throwing:** `getVerification`, `listVerifications`, `requestVerification`, `cancelVerification`, `performSmartLookup`, `searchPostcode`, `getFlow`, `listFlows`, `getArtefact` and `verifyEvisa`. For example, a 404 returns `['status_code' => 404, 'message' => 'Not found']`. API error bodies always include `status_code` and `message`, so check for them before using the response:

```php
$res = $client->getVerification(['id' => 'non-existent']);

if (isset($res['status_code'])) {
  echo 'Request failed: ' . $res['status_code'] . ' ' . $res['message'];
}
```

**These throw `Vouchsafe\VouchsafeApiError`:**
- `verifyPhotoId`, `verifySupportingDocument` and `checkRisk`, on a non-2xx response
- any method, if authentication fails (for example, a wrong client ID or secret)
- any method, if the request can't be completed (for example, a network error)

The exception includes the HTTP status code:

```php
try {
  $res = $client->checkRisk([/* ... */]);
} catch (\Vouchsafe\VouchsafeApiError $e) {
  echo $e->statusCode . ' ' . $e->getMessage();
}
```

## Development

**[See the contribution guidelines for this project](https://github.com/vouchsafe/vouchsafe-php/blob/main/CONTRIBUTING.md)**

Contributions including issues and pull requests are welcome.

To run the project locally, clone the repo and run:

```bash
composer install
make generate # regenerate the OpenAPI files from spec
```

## Further reading

- [Developer docs](https://help.vouchsafe.id/en/collections/12439003-developers)
- [Full API endpoint reference](https://app.vouchsafe.id/docs)
- [3-minute video guide](https://www.youtube.com/playlist?list=PLx6V6SSTMuF_ZNWBPnysvwmdIwboLViE8)
