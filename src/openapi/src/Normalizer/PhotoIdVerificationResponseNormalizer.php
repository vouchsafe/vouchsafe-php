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
class PhotoIdVerificationResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('billable', $data)) {
            $object->billable = $data['billable'];
        }
        if (\array_key_exists('evidence_type', $data)) {
            $object->evidenceType = $data['evidence_type'];
        }
        if (\array_key_exists('outcome', $data)) {
            $object->outcome = $data['outcome'];
        }
        if (\array_key_exists('extracted_details', $data)) {
            $value = $data['extracted_details'];
            if ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issuing_authority', $data['extracted_details']) and \array_key_exists('date_of_issue', $data['extracted_details']) and \array_key_exists('issuing_country', $data['extracted_details'])) && ([] !== \array_intersect_key($data['extracted_details'], ['issuing_authority' => true]) && [] === \array_intersect_key($data['extracted_details'], ['issuer' => true]))) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\DrivingLicenceExtractedDetails::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issuer', $data['extracted_details'])) && ([] !== \array_intersect_key($data['extracted_details'], ['issuer' => true]) && [] === \array_intersect_key($data['extracted_details'], ['issuing_authority' => true]))) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\PASSCardExtractedDetails::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('date_of_issue', $data['extracted_details']) and \array_key_exists('issuing_country', $data['extracted_details']) and \array_key_exists('icao_format', $data['extracted_details']) and \array_key_exists('mrz_code', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['issuing_authority' => true, 'issuer' => true])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\PassportExtractedDetails::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issuing_country', $data['extracted_details']) and \array_key_exists('icao_format', $data['extracted_details']) and \array_key_exists('mrz_code', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['issuing_authority' => true, 'issuer' => true])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\NationalIdExtractedDetails::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['issuing_authority' => true, 'issuer' => true])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdExtractedDetails::class, 'json', $context);
            }
            $object->extractedDetails = $value;
        }
        if (\array_key_exists('validations', $data)) {
            $value_1 = $data['validations'];
            if ((is_array($data['validations']) and \array_key_exists('required_fields_extracted', $data['validations']) and \array_key_exists('has_not_expired', $data['validations']) and \array_key_exists('not_specimen', $data['validations']) and \array_key_exists('not_screenshot', $data['validations']) and \array_key_exists('document_dimensions_matched', $data['validations']) and \array_key_exists('document_features_present', $data['validations']) and \array_key_exists('document_contains_face', $data['validations'])) && ([] !== \array_intersect_key($data['validations'], ['document_features_present' => true]) && [] === \array_intersect_key($data['validations'], ['matches_issuer_database' => true, 'identifier_format_valid' => true]))) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\DrivingLicenceValidation::class, 'json', $context);
            } elseif ((is_array($data['validations']) and \array_key_exists('required_fields_extracted', $data['validations']) and \array_key_exists('compound_identifiers_match', $data['validations']) and \array_key_exists('identifier_format_valid', $data['validations']) and \array_key_exists('not_specimen', $data['validations']) and \array_key_exists('not_screenshot', $data['validations']) and \array_key_exists('document_dimensions_matched', $data['validations']) and \array_key_exists('document_contains_face', $data['validations'])) && ([] !== \array_intersect_key($data['validations'], ['matches_issuer_database' => true, 'identifier_format_valid' => true]) && [] === \array_intersect_key($data['validations'], ['document_features_present' => true]))) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\PASSCardValidation::class, 'json', $context);
            } elseif ((is_array($data['validations']) and \array_key_exists('required_fields_extracted', $data['validations']) and \array_key_exists('compound_identifiers_match', $data['validations']) and \array_key_exists('has_not_expired', $data['validations']) and \array_key_exists('not_specimen', $data['validations']) and \array_key_exists('not_screenshot', $data['validations']) and \array_key_exists('document_dimensions_matched', $data['validations']) and \array_key_exists('document_contains_face', $data['validations']) and \array_key_exists('icao_format_valid', $data['validations'])) && [] === \array_intersect_key($data['validations'], ['document_features_present' => true, 'matches_issuer_database' => true, 'identifier_format_valid' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\PassportValidation::class, 'json', $context);
            } elseif ((is_array($data['validations']) and \array_key_exists('required_fields_extracted', $data['validations']) and \array_key_exists('compound_identifiers_match', $data['validations']) and \array_key_exists('has_not_expired', $data['validations']) and \array_key_exists('not_specimen', $data['validations']) and \array_key_exists('not_screenshot', $data['validations']) and \array_key_exists('document_dimensions_matched', $data['validations']) and \array_key_exists('document_contains_face', $data['validations']) and \array_key_exists('icao_format_valid', $data['validations'])) && [] === \array_intersect_key($data['validations'], ['document_features_present' => true, 'matches_issuer_database' => true, 'identifier_format_valid' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\NationalIdValidation::class, 'json', $context);
            } elseif ((is_array($data['validations']) and \array_key_exists('required_fields_extracted', $data['validations']) and \array_key_exists('not_specimen', $data['validations']) and \array_key_exists('not_screenshot', $data['validations']) and \array_key_exists('document_dimensions_matched', $data['validations']) and \array_key_exists('document_contains_face', $data['validations'])) && [] === \array_intersect_key($data['validations'], ['document_features_present' => true, 'matches_issuer_database' => true, 'identifier_format_valid' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdValidation::class, 'json', $context);
            }
            $object->validations = $value_1;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('verificationMethod', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class, 'verificationMethod');
        }
        $dataArray['verification_method'] = $data->verificationMethod;
        if (!array_key_exists('billable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class, 'billable');
        }
        $dataArray['billable'] = $data->billable;
        if (!array_key_exists('evidenceType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class, 'evidenceType');
        }
        $dataArray['evidence_type'] = $data->evidenceType;
        if (!array_key_exists('outcome', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class, 'outcome');
        }
        $dataArray['outcome'] = $data->outcome;
        $value = $data->extractedDetails;
        if (is_object($data->extractedDetails)) {
            $normalized = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_1 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_2 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_3 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_4 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        $dataArray['extracted_details'] = $value;
        $value_1 = $data->validations;
        if (is_object($data->validations)) {
            $normalized_5 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_5) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        } elseif (is_object($data->validations)) {
            $normalized_6 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_6) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        } elseif (is_object($data->validations)) {
            $normalized_7 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_7) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
        } elseif (is_object($data->validations)) {
            $normalized_8 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_8) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
        } elseif (is_object($data->validations)) {
            $normalized_9 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_1 = \is_iterable($normalized_9) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        $dataArray['validations'] = $value_1;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class => false];
    }
}