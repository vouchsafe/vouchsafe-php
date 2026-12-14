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
class PASSCardValidationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\PASSCardValidation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\PASSCardValidation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\PASSCardValidation();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\PASSCardValidation::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('matches_issuer_database', $data)) {
            $value = $data['matches_issuer_database'];
            if ((is_array($data['matches_issuer_database']) and (\array_key_exists('status', $data['matches_issuer_database']) and $data['matches_issuer_database']['status'] == 'pass')) && ($data['matches_issuer_database']['status'] ?? null) === 'pass') {
                $value = $this->denormalizer->denormalize($data['matches_issuer_database'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['matches_issuer_database']) and (\array_key_exists('status', $data['matches_issuer_database']) and $data['matches_issuer_database']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['matches_issuer_database'])) && ($data['matches_issuer_database']['status'] ?? null) === 'fail') {
                $value = $this->denormalizer->denormalize($data['matches_issuer_database'], \Vouchsafe\OpenAPI\Model\FailPASSCardFailedReason::class, 'json', $context);
            }
            $object->matchesIssuerDatabase = $value;
        }
        if (\array_key_exists('required_fields_extracted', $data)) {
            $value_1 = $data['required_fields_extracted'];
            if ((is_array($data['required_fields_extracted']) and (\array_key_exists('status', $data['required_fields_extracted']) and $data['required_fields_extracted']['status'] == 'pass')) && ($data['required_fields_extracted']['status'] ?? null) === 'pass') {
                $value_1 = $this->denormalizer->denormalize($data['required_fields_extracted'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['required_fields_extracted']) and (\array_key_exists('status', $data['required_fields_extracted']) and $data['required_fields_extracted']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['required_fields_extracted'])) && ($data['required_fields_extracted']['status'] ?? null) === 'fail') {
                $value_1 = $this->denormalizer->denormalize($data['required_fields_extracted'], \Vouchsafe\OpenAPI\Model\FailPASSCardFailedReason::class, 'json', $context);
            }
            $object->requiredFieldsExtracted = $value_1;
        }
        if (\array_key_exists('compound_identifiers_match', $data)) {
            $value_2 = $data['compound_identifiers_match'];
            if ((is_array($data['compound_identifiers_match']) and (\array_key_exists('status', $data['compound_identifiers_match']) and $data['compound_identifiers_match']['status'] == 'pass')) && ($data['compound_identifiers_match']['status'] ?? null) === 'pass') {
                $value_2 = $this->denormalizer->denormalize($data['compound_identifiers_match'], \Vouchsafe\OpenAPI\Model\CompoundIdentifiersCheckPASSCardFailedReasonAnyOf0::class, 'json', $context);
            } elseif ((is_array($data['compound_identifiers_match']) and \array_key_exists('failed_reasons', $data['compound_identifiers_match']) and (\array_key_exists('status', $data['compound_identifiers_match']) and $data['compound_identifiers_match']['status'] == 'fail')) && ($data['compound_identifiers_match']['status'] ?? null) === 'fail') {
                $value_2 = $this->denormalizer->denormalize($data['compound_identifiers_match'], \Vouchsafe\OpenAPI\Model\CompoundIdentifiersCheckPASSCardFailedReasonAnyOf1::class, 'json', $context);
            }
            $object->compoundIdentifiersMatch = $value_2;
        }
        if (\array_key_exists('identifier_format_valid', $data)) {
            $value_3 = $data['identifier_format_valid'];
            if ((is_array($data['identifier_format_valid']) and (\array_key_exists('status', $data['identifier_format_valid']) and $data['identifier_format_valid']['status'] == 'pass')) && ($data['identifier_format_valid']['status'] ?? null) === 'pass') {
                $value_3 = $this->denormalizer->denormalize($data['identifier_format_valid'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['identifier_format_valid']) and (\array_key_exists('status', $data['identifier_format_valid']) and $data['identifier_format_valid']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['identifier_format_valid'])) && ($data['identifier_format_valid']['status'] ?? null) === 'fail') {
                $value_3 = $this->denormalizer->denormalize($data['identifier_format_valid'], \Vouchsafe\OpenAPI\Model\FailPASSCardFailedReason::class, 'json', $context);
            }
            $object->identifierFormatValid = $value_3;
        }
        if (\array_key_exists('has_not_expired', $data)) {
            $value_4 = $data['has_not_expired'];
            if ((is_array($data['has_not_expired']) and (\array_key_exists('status', $data['has_not_expired']) and $data['has_not_expired']['status'] == 'pass')) && ($data['has_not_expired']['status'] ?? null) === 'pass') {
                $value_4 = $this->denormalizer->denormalize($data['has_not_expired'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['has_not_expired']) and (\array_key_exists('status', $data['has_not_expired']) and $data['has_not_expired']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['has_not_expired'])) && ($data['has_not_expired']['status'] ?? null) === 'fail') {
                $value_4 = $this->denormalizer->denormalize($data['has_not_expired'], \Vouchsafe\OpenAPI\Model\FailPASSCardFailedReason::class, 'json', $context);
            }
            $object->hasNotExpired = $value_4;
        }
        if (\array_key_exists('not_specimen', $data)) {
            $value_5 = $data['not_specimen'];
            if ((is_array($data['not_specimen']) and (\array_key_exists('status', $data['not_specimen']) and $data['not_specimen']['status'] == 'pass')) && ($data['not_specimen']['status'] ?? null) === 'pass') {
                $value_5 = $this->denormalizer->denormalize($data['not_specimen'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['not_specimen']) and (\array_key_exists('status', $data['not_specimen']) and $data['not_specimen']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['not_specimen'])) && ($data['not_specimen']['status'] ?? null) === 'fail') {
                $value_5 = $this->denormalizer->denormalize($data['not_specimen'], \Vouchsafe\OpenAPI\Model\FailSpecimenErrorCode::class, 'json', $context);
            }
            $object->notSpecimen = $value_5;
        }
        if (\array_key_exists('not_screenshot', $data)) {
            $value_6 = $data['not_screenshot'];
            if ((is_array($data['not_screenshot']) and (\array_key_exists('status', $data['not_screenshot']) and $data['not_screenshot']['status'] == 'pass')) && ($data['not_screenshot']['status'] ?? null) === 'pass') {
                $value_6 = $this->denormalizer->denormalize($data['not_screenshot'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['not_screenshot']) and (\array_key_exists('status', $data['not_screenshot']) and $data['not_screenshot']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['not_screenshot'])) && ($data['not_screenshot']['status'] ?? null) === 'fail') {
                $value_6 = $this->denormalizer->denormalize($data['not_screenshot'], \Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class, 'json', $context);
            }
            $object->notScreenshot = $value_6;
        }
        if (\array_key_exists('document_dimensions_matched', $data)) {
            $value_7 = $data['document_dimensions_matched'];
            if ((is_array($data['document_dimensions_matched']) and \array_key_exists('score', $data['document_dimensions_matched']) and (\array_key_exists('status', $data['document_dimensions_matched']) and $data['document_dimensions_matched']['status'] == 'pass')) && ($data['document_dimensions_matched']['status'] ?? null) === 'pass') {
                $value_7 = $this->denormalizer->denormalize($data['document_dimensions_matched'], \Vouchsafe\OpenAPI\Model\ScoreCheckDocumentDimensionsErrorCodeAnyOf0::class, 'json', $context);
            } elseif ((is_array($data['document_dimensions_matched']) and \array_key_exists('failed_reasons', $data['document_dimensions_matched']) and \array_key_exists('score', $data['document_dimensions_matched']) and (\array_key_exists('status', $data['document_dimensions_matched']) and $data['document_dimensions_matched']['status'] == 'fail')) && ($data['document_dimensions_matched']['status'] ?? null) === 'fail') {
                $value_7 = $this->denormalizer->denormalize($data['document_dimensions_matched'], \Vouchsafe\OpenAPI\Model\ScoreCheckDocumentDimensionsErrorCodeAnyOf1::class, 'json', $context);
            }
            $object->documentDimensionsMatched = $value_7;
        }
        if (\array_key_exists('document_contains_face', $data)) {
            $value_8 = $data['document_contains_face'];
            if ((is_array($data['document_contains_face']) and (\array_key_exists('status', $data['document_contains_face']) and $data['document_contains_face']['status'] == 'pass')) && ($data['document_contains_face']['status'] ?? null) === 'pass') {
                $value_8 = $this->denormalizer->denormalize($data['document_contains_face'], \Vouchsafe\OpenAPI\Model\Pass::class, 'json', $context);
            } elseif ((is_array($data['document_contains_face']) and (\array_key_exists('status', $data['document_contains_face']) and $data['document_contains_face']['status'] == 'fail') and \array_key_exists('failed_reasons', $data['document_contains_face'])) && ($data['document_contains_face']['status'] ?? null) === 'fail') {
                $value_8 = $this->denormalizer->denormalize($data['document_contains_face'], \Vouchsafe\OpenAPI\Model\FailDocumentFaceErrorCode::class, 'json', $context);
            }
            $object->documentContainsFace = $value_8;
        }
        if (\array_key_exists('face_match', $data)) {
            $value_9 = $data['face_match'];
            if ((is_array($data['face_match']) and \array_key_exists('score', $data['face_match']) and (\array_key_exists('status', $data['face_match']) and $data['face_match']['status'] == 'pass')) && ($data['face_match']['status'] ?? null) === 'pass') {
                $value_9 = $this->denormalizer->denormalize($data['face_match'], \Vouchsafe\OpenAPI\Model\ScoreCheckFaceMatchErrorCodeAnyOf0::class, 'json', $context);
            } elseif ((is_array($data['face_match']) and \array_key_exists('failed_reasons', $data['face_match']) and \array_key_exists('score', $data['face_match']) and (\array_key_exists('status', $data['face_match']) and $data['face_match']['status'] == 'fail')) && ($data['face_match']['status'] ?? null) === 'fail') {
                $value_9 = $this->denormalizer->denormalize($data['face_match'], \Vouchsafe\OpenAPI\Model\ScoreCheckFaceMatchErrorCodeAnyOf1::class, 'json', $context);
            }
            $object->faceMatch = $value_9;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('matchesIssuerDatabase', get_object_vars($data)) && null !== ($data->matchesIssuerDatabase ?? null)) {
            $value = $data->matchesIssuerDatabase;
            if (is_object($data->matchesIssuerDatabase)) {
                $normalized = $this->normalizer->normalize($data->matchesIssuerDatabase, 'json', $context);
                $value = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->matchesIssuerDatabase)) {
                $normalized_1 = $this->normalizer->normalize($data->matchesIssuerDatabase, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['matches_issuer_database'] = $value;
        }
        $value_1 = $data->requiredFieldsExtracted;
        if (is_object($data->requiredFieldsExtracted)) {
            $normalized_2 = $this->normalizer->normalize($data->requiredFieldsExtracted, 'json', $context);
            $value_1 = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        } elseif (is_object($data->requiredFieldsExtracted)) {
            $normalized_3 = $this->normalizer->normalize($data->requiredFieldsExtracted, 'json', $context);
            $value_1 = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        $dataArray['required_fields_extracted'] = $value_1;
        $value_2 = $data->compoundIdentifiersMatch;
        if (is_object($data->compoundIdentifiersMatch)) {
            $normalized_4 = $this->normalizer->normalize($data->compoundIdentifiersMatch, 'json', $context);
            $value_2 = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        } elseif (is_object($data->compoundIdentifiersMatch)) {
            $normalized_5 = $this->normalizer->normalize($data->compoundIdentifiersMatch, 'json', $context);
            $value_2 = \is_iterable($normalized_5) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        $dataArray['compound_identifiers_match'] = $value_2;
        $value_3 = $data->identifierFormatValid;
        if (is_object($data->identifierFormatValid)) {
            $normalized_6 = $this->normalizer->normalize($data->identifierFormatValid, 'json', $context);
            $value_3 = \is_iterable($normalized_6) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        } elseif (is_object($data->identifierFormatValid)) {
            $normalized_7 = $this->normalizer->normalize($data->identifierFormatValid, 'json', $context);
            $value_3 = \is_iterable($normalized_7) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        $dataArray['identifier_format_valid'] = $value_3;
        if (array_key_exists('hasNotExpired', get_object_vars($data)) && null !== ($data->hasNotExpired ?? null)) {
            $value_4 = $data->hasNotExpired;
            if (is_object($data->hasNotExpired)) {
                $normalized_8 = $this->normalizer->normalize($data->hasNotExpired, 'json', $context);
                $value_4 = \is_iterable($normalized_8) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
            } elseif (is_object($data->hasNotExpired)) {
                $normalized_9 = $this->normalizer->normalize($data->hasNotExpired, 'json', $context);
                $value_4 = \is_iterable($normalized_9) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['has_not_expired'] = $value_4;
        }
        $value_5 = $data->notSpecimen;
        if (is_object($data->notSpecimen)) {
            $normalized_10 = $this->normalizer->normalize($data->notSpecimen, 'json', $context);
            $value_5 = \is_iterable($normalized_10) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_10) : $normalized_10;
        } elseif (is_object($data->notSpecimen)) {
            $normalized_11 = $this->normalizer->normalize($data->notSpecimen, 'json', $context);
            $value_5 = \is_iterable($normalized_11) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        $dataArray['not_specimen'] = $value_5;
        $value_6 = $data->notScreenshot;
        if (is_object($data->notScreenshot)) {
            $normalized_12 = $this->normalizer->normalize($data->notScreenshot, 'json', $context);
            $value_6 = \is_iterable($normalized_12) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_12) : $normalized_12;
        } elseif (is_object($data->notScreenshot)) {
            $normalized_13 = $this->normalizer->normalize($data->notScreenshot, 'json', $context);
            $value_6 = \is_iterable($normalized_13) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_13) : $normalized_13;
        }
        $dataArray['not_screenshot'] = $value_6;
        $value_7 = $data->documentDimensionsMatched;
        if (is_object($data->documentDimensionsMatched)) {
            $normalized_14 = $this->normalizer->normalize($data->documentDimensionsMatched, 'json', $context);
            $value_7 = \is_iterable($normalized_14) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_14) : $normalized_14;
        } elseif (is_object($data->documentDimensionsMatched)) {
            $normalized_15 = $this->normalizer->normalize($data->documentDimensionsMatched, 'json', $context);
            $value_7 = \is_iterable($normalized_15) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_15) : $normalized_15;
        }
        $dataArray['document_dimensions_matched'] = $value_7;
        $value_8 = $data->documentContainsFace;
        if (is_object($data->documentContainsFace)) {
            $normalized_16 = $this->normalizer->normalize($data->documentContainsFace, 'json', $context);
            $value_8 = \is_iterable($normalized_16) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_16) : $normalized_16;
        } elseif (is_object($data->documentContainsFace)) {
            $normalized_17 = $this->normalizer->normalize($data->documentContainsFace, 'json', $context);
            $value_8 = \is_iterable($normalized_17) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_17) : $normalized_17;
        }
        $dataArray['document_contains_face'] = $value_8;
        if (array_key_exists('faceMatch', get_object_vars($data)) && null !== ($data->faceMatch ?? null)) {
            $value_9 = $data->faceMatch;
            if (is_object($data->faceMatch)) {
                $normalized_18 = $this->normalizer->normalize($data->faceMatch, 'json', $context);
                $value_9 = \is_iterable($normalized_18) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_18) : $normalized_18;
            } elseif (is_object($data->faceMatch)) {
                $normalized_19 = $this->normalizer->normalize($data->faceMatch, 'json', $context);
                $value_9 = \is_iterable($normalized_19) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_19) : $normalized_19;
            }
            $dataArray['face_match'] = $value_9;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\PASSCardValidation::class => false];
    }
}