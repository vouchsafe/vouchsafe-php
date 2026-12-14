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
class PhotoIdEvidenceItemApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('step', $data)) {
            $object->step = $data['step'];
        }
        if (\array_key_exists('outcome', $data)) {
            $object->outcome = $data['outcome'];
        }
        if (\array_key_exists('evidence_type', $data)) {
            $object->evidenceType = $data['evidence_type'];
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('artefacts', $data)) {
            $values = [];
            foreach ($data['artefacts'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\ArtefactApi::class, 'json', $context);
            }
            $object->artefacts = $values;
        }
        if (\array_key_exists('extracted_details', $data)) {
            $value_1 = $data['extracted_details'];
            if ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('smart_card_number', $data['extracted_details'])) && [] !== \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\NecDetailsApi::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\CitizenCardDetailsApi::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issuing_country', $data['extracted_details']) and \array_key_exists('mrz_code', $data['extracted_details']) and \array_key_exists('icao_format', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\PassportDetailsApi::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issuing_country', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\DrivingLicenceDetailsApi::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\YoungScotDetailsApi::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issuing_country', $data['extracted_details']) and \array_key_exists('icao_format', $data['extracted_details']) and \array_key_exists('mrz_code', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\NationalIdDetailsApi::class, 'json', $context);
            } elseif ((is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('document_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details'])) && [] === \array_intersect_key($data['extracted_details'], ['smart_card_number' => true])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdDetailsApi::class, 'json', $context);
            }
            $object->extractedDetails = $value_1;
        }
        if (\array_key_exists('validations', $data)) {
            $value_2 = $data['validations'];
            if (is_array($data['validations']) and \array_key_exists('issuing_country_allowed', $data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('compound_identifiers_match', $data['validations']) and \array_key_exists('icao_format_valid', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\PassportValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('not_sample_or_internal_use', $data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('security_features_present', $data['validations']) and \array_key_exists('identifier_format_valid', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\DrivingLicenceValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('issuing_country_allowed', $data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('compound_identifiers_match', $data['validations']) and \array_key_exists('icao_format_valid', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\NationalIdValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('matches_issuer_database', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\CitizenCardValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('security_features_present', $data['validations']) and \array_key_exists('identifier_format_valid', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\YoungScotValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('security_features_present', $data['validations']) and \array_key_exists('identifier_format_valid', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\NecValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('document_borders_detected', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\IdCardValidationApi::class, 'json', $context);
            } elseif (is_array($data['validations']) and \array_key_exists('document_borders_detected', $data['validations']) and \array_key_exists('security_features_present', $data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdValidationApi::class, 'json', $context);
            }
            $object->validations = $value_2;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('step', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, 'step');
        }
        $dataArray['step'] = $data->step;
        if (!array_key_exists('outcome', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, 'outcome');
        }
        $dataArray['outcome'] = $data->outcome;
        if (!array_key_exists('evidenceType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, 'evidenceType');
        }
        $dataArray['evidence_type'] = $data->evidenceType;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (!array_key_exists('artefacts', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, 'artefacts');
        }
        $values = null;
        if (null !== $data->artefacts) {
            $values = [];
            foreach ($data->artefacts as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['artefacts'] = $values;
        $value_1 = $data->extractedDetails;
        if (is_object($data->extractedDetails)) {
            $normalized_1 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_2 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_3 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_4 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_5 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_5) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_6 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_6) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_7 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_7) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        $dataArray['extracted_details'] = $value_1;
        $value_2 = $data->validations;
        if (is_object($data->validations)) {
            $normalized_8 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_8) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
        } elseif (is_object($data->validations)) {
            $normalized_9 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_9) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
        } elseif (is_object($data->validations)) {
            $normalized_10 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_10) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_10) : $normalized_10;
        } elseif (is_object($data->validations)) {
            $normalized_11 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_11) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_11) : $normalized_11;
        } elseif (is_object($data->validations)) {
            $normalized_12 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_12) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_12) : $normalized_12;
        } elseif (is_object($data->validations)) {
            $normalized_13 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_13) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_13) : $normalized_13;
        } elseif (is_object($data->validations)) {
            $normalized_14 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_14) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_14) : $normalized_14;
        } elseif (is_object($data->validations)) {
            $normalized_15 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_15) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_15) : $normalized_15;
        }
        $dataArray['validations'] = $value_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class => false];
    }
}