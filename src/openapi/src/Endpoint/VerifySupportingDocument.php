<?php

namespace Vouchsafe\OpenAPI\Endpoint;

class VerifySupportingDocument extends \Vouchsafe\OpenAPI\Runtime\Client\BaseEndpoint implements \Vouchsafe\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * **Experimental (beta):** This feature is new and currently in beta.
     * Extract and validate a supporting document.
     * This endpoint accepts a document file (PDF, JPG, or PNG) and extracts personal identity information and address details.
     * Extracted addresses are returned both as a flat `first_line_of_address`/`postcode` pair and as structured
     * `addresses_formatted` (`residence_number`, `building_name`, `street`, `city`, `postcode`, `region`) — the same
     * name and shape as in the postcode search endpoint. Extraction produces at most one address;
     * `addresses_formatted` is empty when no address fields were extracted.
     * **Request format:** This endpoint accepts `multipart/form-data` with:
     * - `document` - The document file (PDF, JPG, or PNG, max 10MB)
     * - `sub_type` (required) - The type of document (e.g., `BankStatement`, `UtilityBill`). See "Supported document types" below.
     * - `minimum_document_length` (optional) - Minimum document age in months. Documents older than this will fail the `document_age_valid` check.
     * **Supported document types (`sub_type`):**
     * - `Payslip` - Employment payslips
     * - `PensionAnnualStatement` - Pension statements
     * - `BenefitsLetter` - Government benefits letters
     * - `HMPPSLetter` - Probation service letters
     * - `NHSLetter` - NHS correspondence
     * - `BankStatement` - Bank account statements
     * - `CreditCardStatement` - Credit card statements
     * - `MortgageStatement` - Mortgage statements
     * - `UtilityBill` - Gas, electricity, water bills
     * - `MobilePhoneBill` - Mobile phone bills
     * **Validations performed:**
     * - `required_fields_extracted` - Key identity fields were successfully extracted. These are: `first_name`, `last_name`, `first_line_of_address` and `postcode`
     * - `category_match` - Document matches the specified sub_type
     * - `document_age_valid` - Document is within acceptable age range (only if `minimum_document_length` provided)
     * - `document_complete_and_legible` - Document is complete and readable
     * - `tampering_signals_check` - No signs of document tampering detected
     * Sandbox testing:
     * In sandbox mode, the endpoint returns a mock "pass" response with sandbox values. No actual document processing occurs.
     * > **Request behaviour:** This is a synchronous endpoint. Processing typically takes 5-15 seconds
     * > depending on document complexity.
     * > This endpoint supports sandbox mode. [See how sandbox mode works](https://docs.vouchsafe.id/sandbox).
     * @param \Vouchsafe\OpenAPI\Model\VerifySupportingDocumentsPostBody $requestBody
     */
    public function __construct(\Vouchsafe\OpenAPI\Model\VerifySupportingDocumentsPostBody $requestBody)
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
        return '/verify/supporting-documents';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Vouchsafe\OpenAPI\Model\VerifySupportingDocumentsPostBody) {
            $bodyBuilder = new \Jane\Component\OpenApiRuntime\Client\MultipartStreamBuilder();
            $formParameters = $this->normalizeBody($serializer, $this->body);
            $partOptions = ['document' => ['filename' => 'document']];
            foreach ($formParameters as $key => $value) {
                $value = is_int($value) ? (string) $value : $value;
                $value = is_bool($value) ? $value ? 'true' : 'false' : $value;
                if (is_array($value) || $value instanceof \stdClass) {
                    $value = $serializer->serialize((array) $value, 'json');
                }
                $resourceOptions = $partOptions[$key] ?? [];
                if (isset($resourceOptions['filename'])) {
                    $uri = null;
                    if (is_resource($value)) {
                        $uri = stream_get_meta_data($value)['uri'];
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
     * @throws \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentBadRequestException
     * @throws \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentUnauthorizedException
     * @throws \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentForbiddenException
     * @throws \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentUnprocessableEntityException
     * @throws \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentServiceUnavailableException
     * @throws \Vouchsafe\OpenAPI\Exception\BadResponseException
     *
     * @return \Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentBadRequestException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentUnauthorizedException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentForbiddenException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentUnprocessableEntityException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Vouchsafe\OpenAPI\Exception\VerifySupportingDocumentServiceUnavailableException($serializer->deserialize($body, 'Vouchsafe\OpenAPI\Model\ApiErrorResponse', 'json'), $response);
        }
        throw new \Vouchsafe\OpenAPI\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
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