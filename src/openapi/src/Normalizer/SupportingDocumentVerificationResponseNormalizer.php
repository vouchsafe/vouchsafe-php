<?php

namespace Vouchsafe\OpenAPI\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Vouchsafe\OpenAPI\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SupportingDocumentVerificationResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('billable', $data) && \is_int($data['billable'])) {
            $data['billable'] = (bool) $data['billable'];
        }
        if (\array_key_exists('verification_method', $data)) {
            $object->verificationMethod = $data['verification_method'];
        }
        if (\array_key_exists('evidence_type', $data)) {
            $object->evidenceType = $data['evidence_type'];
        }
        if (\array_key_exists('billable', $data)) {
            $object->billable = $data['billable'];
        }
        if (\array_key_exists('outcome', $data)) {
            $object->outcome = $data['outcome'];
        }
        if (\array_key_exists('extracted_details', $data)) {
            $value = $data['extracted_details'];
            if ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('first_line_of_address', $data['extracted_details']) and \array_key_exists('postcode', $data['extracted_details']) and \array_key_exists('addresses_formatted', $data['extracted_details']) and \array_key_exists('document_date', $data['extracted_details']) and \array_key_exists('document_category', $data['extracted_details']) and \array_key_exists('unique_identifier', $data['extracted_details']) and \array_key_exists('issuer', $data['extracted_details'])) && [] !== \array_intersect_key($data['extracted_details'], ['first_name' => true, 'last_name' => true, 'first_line_of_address' => true, 'postcode' => true, 'addresses_formatted' => true, 'document_date' => true, 'document_category' => true, 'unique_identifier' => true, 'issuer' => true])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'json', $context);
            } elseif (is_array($data['extracted_details']) && [] === \array_intersect_key($data['extracted_details'], ['first_name' => true, 'last_name' => true, 'first_line_of_address' => true, 'postcode' => true, 'addresses_formatted' => true, 'document_date' => true, 'document_category' => true, 'unique_identifier' => true, 'issuer' => true])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\RecordStringNever::class, 'json', $context);
            }
            $object->extractedDetails = $value;
        }
        if (\array_key_exists('validations', $data)) {
            $value_1 = $data['validations'];
            if (is_array($data['validations']) && [] !== \array_intersect_key($data['validations'], ['required_fields_extracted' => true, 'category_match' => true, 'document_age_valid' => true, 'document_complete_and_legible' => true, 'tampering_signals_check' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\SupportingDocumentValidations::class, 'json', $context);
            } elseif (is_array($data['validations']) && [] === \array_intersect_key($data['validations'], ['required_fields_extracted' => true, 'category_match' => true, 'document_age_valid' => true, 'document_complete_and_legible' => true, 'tampering_signals_check' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\RecordStringNever::class, 'json', $context);
            }
            $object->validations = $value_1;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('verificationMethod', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class, 'verificationMethod');
        }
        $dataArray['verification_method'] = $data->verificationMethod;
        if (!array_key_exists('evidenceType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class, 'evidenceType');
        }
        $dataArray['evidence_type'] = $data->evidenceType;
        if (!array_key_exists('billable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class, 'billable');
        }
        $dataArray['billable'] = $data->billable;
        if (!array_key_exists('outcome', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class, 'outcome');
        }
        $dataArray['outcome'] = $data->outcome;
        $value = $data->extractedDetails;
        if (is_object($data->extractedDetails)) {
            $normalized = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_1 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $dataArray['extracted_details'] = $value;
        $value_1 = $data->validations;
        if (is_object($data->validations)) {
            $normalized_2 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        } elseif (is_object($data->validations)) {
            $normalized_3 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        $dataArray['validations'] = $value_1;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class => false];
    }
}