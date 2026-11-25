<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class RiskPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * Given name(s). Required.
     *
     * @var string
     */
    protected $firstName;
    /**
     * Family name. Required.
     *
     * @var string
     */
    protected $lastName;
    /**
     * Email address. Required.
     *
     * @var string
     */
    protected $email;
    /**
     * Date of birth in YYYY-MM-DD format. Required.
     *
     * @var string
     */
    protected $dateOfBirth;
    /**
     * JSON-encoded array of optional enrichment checks to run.
     * Accepted values: `"OFFICIAL_RECORDS"`, `"ONLINE_FOOTPRINT"`, `"AML"`, `"ADVERSE_MEDIA"`.
     * 
     * `"CREDIT_BUREAU"` is deprecated.
     *
     * @var string
     */
    protected $enrichments;
    /**
     * Required when `enrichments` includes `"OFFICIAL_RECORDS"`.
     * 
     * Must include `residence_number` (or `building_name`), `postcode`, `city` and `country_code`. `street` is optional, but omitting it may affect match rates.
     * 
     * The easiest way to get a valid address is to pass a result from `GET /postcode`.
     * 
     * Example: a house, `10 Downing Street, London, SW1A 2AA`:
     * ```json
     * {
     *   "residence_number": "10",
     *   "building_name": null,
     *   "street": "Downing Street",
     *   "city": "London",
     *   "postcode": "SW1A 2AA",
     *   "region": null,
     *   "country_code": "GB"
     * }
     * ```
     * 
     * Example: a flat in a named building, `Flat 2, Rose Court, 10 Downing Street, London, SW1A 2AA`:
     * ```json
     * {
     *   "residence_number": "Flat 2, 10",
     *   "building_name": "Rose Court",
     *   "street": "Downing Street",
     *   "city": "London",
     *   "postcode": "SW1A 2AA",
     *   "region": null,
     *   "country_code": "GB"
     * }
     * ```
     *
     * @var string
     */
    protected $address;
    /**
     * The person's phone number, in E.164 format (e.g. `+447700900123`). Numbers without a country code are treated as UK numbers.
     * 
     * Improves match rates for `ONLINE_FOOTPRINT` and, for UK numbers, `OFFICIAL_RECORDS`.
     * 
     * If we can't read the number, the request still succeeds, but `PHONE_SCORE` returns `NOT_PERFORMED` with reason `INVALID_PHONE_FORMAT`.
     *
     * @var string
     */
    protected $phone;
    /**
     * JSON-encoded object setting the pass/fail thresholds for enrichment checks. Both keys are optional.
     * 
     * | Key | Accepts | Default |
     * |---|---|---|
     * | `online_footprint` | Number from 0 to 100. Pass/fail threshold for `ONLINE_FOOTPRINT`. | 50 |
     * | `aml` | Number from 0 to 100. Pass/fail threshold for `AML`. | 96 |
     * 
     * ```json
     * { "online_footprint": 50, "aml": 96 }
     * ```
     *
     * @var string
     */
    protected $thresholds;
    /**
     * Face scan image (JPEG or PNG, max 10 MB). Optional binary file field.
     *
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    protected $faceScan;
    /**
     * Given name(s). Required.
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * Given name(s). Required.
     *
     * @param string $firstName
     *
     * @return self
     */
    public function setFirstName(string $firstName): self
    {
        $this->initialized['firstName'] = true;
        $this->firstName = $firstName;
        return $this;
    }
    /**
     * Family name. Required.
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * Family name. Required.
     *
     * @param string $lastName
     *
     * @return self
     */
    public function setLastName(string $lastName): self
    {
        $this->initialized['lastName'] = true;
        $this->lastName = $lastName;
        return $this;
    }
    /**
     * Email address. Required.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
    /**
     * Email address. Required.
     *
     * @param string $email
     *
     * @return self
     */
    public function setEmail(string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * Date of birth in YYYY-MM-DD format. Required.
     *
     * @return string
     */
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    /**
     * Date of birth in YYYY-MM-DD format. Required.
     *
     * @param string $dateOfBirth
     *
     * @return self
     */
    public function setDateOfBirth(string $dateOfBirth): self
    {
        $this->initialized['dateOfBirth'] = true;
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }
    /**
     * JSON-encoded array of optional enrichment checks to run.
     * Accepted values: `"OFFICIAL_RECORDS"`, `"ONLINE_FOOTPRINT"`, `"AML"`, `"ADVERSE_MEDIA"`.
     * 
     * `"CREDIT_BUREAU"` is deprecated.
     *
     * @return string
     */
    public function getEnrichments(): string
    {
        return $this->enrichments;
    }
    /**
    * JSON-encoded array of optional enrichment checks to run.
    Accepted values: `"OFFICIAL_RECORDS"`, `"ONLINE_FOOTPRINT"`, `"AML"`, `"ADVERSE_MEDIA"`.
    
    `"CREDIT_BUREAU"` is deprecated.
    *
    * @param string $enrichments
    *
    * @return self
    */
    public function setEnrichments(string $enrichments): self
    {
        $this->initialized['enrichments'] = true;
        $this->enrichments = $enrichments;
        return $this;
    }
    /**
     * Required when `enrichments` includes `"OFFICIAL_RECORDS"`.
     * 
     * Must include `residence_number` (or `building_name`), `postcode`, `city` and `country_code`. `street` is optional, but omitting it may affect match rates.
     * 
     * The easiest way to get a valid address is to pass a result from `GET /postcode`.
     * 
     * Example: a house, `10 Downing Street, London, SW1A 2AA`:
     * ```json
     * {
     *   "residence_number": "10",
     *   "building_name": null,
     *   "street": "Downing Street",
     *   "city": "London",
     *   "postcode": "SW1A 2AA",
     *   "region": null,
     *   "country_code": "GB"
     * }
     * ```
     * 
     * Example: a flat in a named building, `Flat 2, Rose Court, 10 Downing Street, London, SW1A 2AA`:
     * ```json
     * {
     *   "residence_number": "Flat 2, 10",
     *   "building_name": "Rose Court",
     *   "street": "Downing Street",
     *   "city": "London",
     *   "postcode": "SW1A 2AA",
     *   "region": null,
     *   "country_code": "GB"
     * }
     * ```
     *
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }
    /**
    * Required when `enrichments` includes `"OFFICIAL_RECORDS"`.
    
    Must include `residence_number` (or `building_name`), `postcode`, `city` and `country_code`. `street` is optional, but omitting it may affect match rates.
    
    The easiest way to get a valid address is to pass a result from `GET /postcode`.
    
    Example: a house, `10 Downing Street, London, SW1A 2AA`:
    ```json
    {
     "residence_number": "10",
     "building_name": null,
     "street": "Downing Street",
     "city": "London",
     "postcode": "SW1A 2AA",
     "region": null,
     "country_code": "GB"
    }
    ```
    
    Example: a flat in a named building, `Flat 2, Rose Court, 10 Downing Street, London, SW1A 2AA`:
    ```json
    {
     "residence_number": "Flat 2, 10",
     "building_name": "Rose Court",
     "street": "Downing Street",
     "city": "London",
     "postcode": "SW1A 2AA",
     "region": null,
     "country_code": "GB"
    }
    ```
    *
    * @param string $address
    *
    * @return self
    */
    public function setAddress(string $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * The person's phone number, in E.164 format (e.g. `+447700900123`). Numbers without a country code are treated as UK numbers.
     * 
     * Improves match rates for `ONLINE_FOOTPRINT` and, for UK numbers, `OFFICIAL_RECORDS`.
     * 
     * If we can't read the number, the request still succeeds, but `PHONE_SCORE` returns `NOT_PERFORMED` with reason `INVALID_PHONE_FORMAT`.
     *
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }
    /**
    * The person's phone number, in E.164 format (e.g. `+447700900123`). Numbers without a country code are treated as UK numbers.
    
    Improves match rates for `ONLINE_FOOTPRINT` and, for UK numbers, `OFFICIAL_RECORDS`.
    
    If we can't read the number, the request still succeeds, but `PHONE_SCORE` returns `NOT_PERFORMED` with reason `INVALID_PHONE_FORMAT`.
    *
    * @param string $phone
    *
    * @return self
    */
    public function setPhone(string $phone): self
    {
        $this->initialized['phone'] = true;
        $this->phone = $phone;
        return $this;
    }
    /**
     * JSON-encoded object setting the pass/fail thresholds for enrichment checks. Both keys are optional.
     * 
     * | Key | Accepts | Default |
     * |---|---|---|
     * | `online_footprint` | Number from 0 to 100. Pass/fail threshold for `ONLINE_FOOTPRINT`. | 50 |
     * | `aml` | Number from 0 to 100. Pass/fail threshold for `AML`. | 96 |
     * 
     * ```json
     * { "online_footprint": 50, "aml": 96 }
     * ```
     *
     * @return string
     */
    public function getThresholds(): string
    {
        return $this->thresholds;
    }
    /**
    * JSON-encoded object setting the pass/fail thresholds for enrichment checks. Both keys are optional.
    
    | Key | Accepts | Default |
    |---|---|---|
    | `online_footprint` | Number from 0 to 100. Pass/fail threshold for `ONLINE_FOOTPRINT`. | 50 |
    | `aml` | Number from 0 to 100. Pass/fail threshold for `AML`. | 96 |
    
    ```json
    { "online_footprint": 50, "aml": 96 }
    ```
    *
    * @param string $thresholds
    *
    * @return self
    */
    public function setThresholds(string $thresholds): self
    {
        $this->initialized['thresholds'] = true;
        $this->thresholds = $thresholds;
        return $this;
    }
    /**
     * Face scan image (JPEG or PNG, max 10 MB). Optional binary file field.
     *
     * @return string|resource|\Psr\Http\Message\StreamInterface
     */
    public function getFaceScan()
    {
        return $this->faceScan;
    }
    /**
     * Face scan image (JPEG or PNG, max 10 MB). Optional binary file field.
     *
     * @param string|resource|\Psr\Http\Message\StreamInterface $faceScan
     *
     * @return self
     */
    public function setFaceScan($faceScan): self
    {
        $this->initialized['faceScan'] = true;
        $this->faceScan = $faceScan;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['firstName' => ['first_name', 'getFirstName', 'setFirstName'], 'lastName' => ['last_name', 'getLastName', 'setLastName'], 'email' => ['email', 'getEmail', 'setEmail'], 'dateOfBirth' => ['date_of_birth', 'getDateOfBirth', 'setDateOfBirth'], 'enrichments' => ['enrichments', 'getEnrichments', 'setEnrichments'], 'address' => ['address', 'getAddress', 'setAddress'], 'phone' => ['phone', 'getPhone', 'setPhone'], 'thresholds' => ['thresholds', 'getThresholds', 'setThresholds'], 'faceScan' => ['face_scan', 'getFaceScan', 'setFaceScan']];
    }
}