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
class IdCardValidationApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\IdCardValidationApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\IdCardValidationApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\IdCardValidationApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\IdCardValidationApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('required_fields_extracted', $data)) {
            $object->requiredFieldsExtracted = $this->denormalizer->denormalize($data['required_fields_extracted'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('photo_id_type_accepted', $data)) {
            $object->photoIdTypeAccepted = $this->denormalizer->denormalize($data['photo_id_type_accepted'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('issuing_country_allowed', $data)) {
            $object->issuingCountryAllowed = $this->denormalizer->denormalize($data['issuing_country_allowed'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('document_contains_face', $data)) {
            $object->documentContainsFace = $this->denormalizer->denormalize($data['document_contains_face'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('date_fields_valid', $data)) {
            $object->dateFieldsValid = $this->denormalizer->denormalize($data['date_fields_valid'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('not_sample_or_internal_use', $data)) {
            $object->notSampleOrInternalUse = $this->denormalizer->denormalize($data['not_sample_or_internal_use'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('document_borders_detected', $data)) {
            $object->documentBordersDetected = $this->denormalizer->denormalize($data['document_borders_detected'], \Vouchsafe\OpenAPI\Model\IdCardValidationApiDocumentBordersDetected::class, 'json', $context);
        }
        if (\array_key_exists('face_match', $data)) {
            $object->faceMatch = $this->denormalizer->denormalize($data['face_match'], \Vouchsafe\OpenAPI\Model\IdCardValidationApiFaceMatch::class, 'json', $context);
        }
        if (\array_key_exists('dates_of_birth_consistent', $data)) {
            $object->datesOfBirthConsistent = $this->denormalizer->denormalize($data['dates_of_birth_consistent'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('names_consistent', $data)) {
            $object->namesConsistent = $this->denormalizer->denormalize($data['names_consistent'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('referee_over_18', $data)) {
            $object->refereeOver18 = $this->denormalizer->denormalize($data['referee_over_18'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('referee_biometrics_dissimilar', $data)) {
            $object->refereeBiometricsDissimilar = $this->denormalizer->denormalize($data['referee_biometrics_dissimilar'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('tampering_signals_check', $data)) {
            $object->tamperingSignalsCheck = $this->denormalizer->denormalize($data['tampering_signals_check'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('matches_issuer_database', $data)) {
            $object->matchesIssuerDatabase = $this->denormalizer->denormalize($data['matches_issuer_database'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('identifier_format_valid', $data)) {
            $object->identifierFormatValid = $this->denormalizer->denormalize($data['identifier_format_valid'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('compound_identifiers_match', $data)) {
            $object->compoundIdentifiersMatch = $this->denormalizer->denormalize($data['compound_identifiers_match'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('has_not_expired', $data)) {
            $object->hasNotExpired = $this->denormalizer->denormalize($data['has_not_expired'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('icao_format_valid', $data)) {
            $object->icaoFormatValid = $this->denormalizer->denormalize($data['icao_format_valid'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('requiredFieldsExtracted', get_object_vars($data)) && null !== ($data->requiredFieldsExtracted ?? null)) {
            $normalized = $this->normalizer->normalize($data->requiredFieldsExtracted, 'json', $context);
            $dataArray['required_fields_extracted'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('photoIdTypeAccepted', get_object_vars($data)) && null !== ($data->photoIdTypeAccepted ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->photoIdTypeAccepted, 'json', $context);
            $dataArray['photo_id_type_accepted'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('issuingCountryAllowed', get_object_vars($data)) && null !== ($data->issuingCountryAllowed ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->issuingCountryAllowed, 'json', $context);
            $dataArray['issuing_country_allowed'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('documentContainsFace', get_object_vars($data)) && null !== ($data->documentContainsFace ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->documentContainsFace, 'json', $context);
            $dataArray['document_contains_face'] = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('dateFieldsValid', get_object_vars($data)) && null !== ($data->dateFieldsValid ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->dateFieldsValid, 'json', $context);
            $dataArray['date_fields_valid'] = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('notSampleOrInternalUse', get_object_vars($data)) && null !== ($data->notSampleOrInternalUse ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->notSampleOrInternalUse, 'json', $context);
            $dataArray['not_sample_or_internal_use'] = \is_iterable($normalized_5) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (!array_key_exists('documentBordersDetected', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\IdCardValidationApi::class, 'documentBordersDetected');
        }
        $normalized_6 = $data->documentBordersDetected === null ? null : $this->normalizer->normalize($data->documentBordersDetected, 'json', $context);
        $dataArray['document_borders_detected'] = \is_iterable($normalized_6) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        if (array_key_exists('faceMatch', get_object_vars($data)) && null !== ($data->faceMatch ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->faceMatch, 'json', $context);
            $dataArray['face_match'] = \is_iterable($normalized_7) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('datesOfBirthConsistent', get_object_vars($data)) && null !== ($data->datesOfBirthConsistent ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->datesOfBirthConsistent, 'json', $context);
            $dataArray['dates_of_birth_consistent'] = \is_iterable($normalized_8) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('namesConsistent', get_object_vars($data)) && null !== ($data->namesConsistent ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->namesConsistent, 'json', $context);
            $dataArray['names_consistent'] = \is_iterable($normalized_9) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('refereeOver18', get_object_vars($data)) && null !== ($data->refereeOver18 ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->refereeOver18, 'json', $context);
            $dataArray['referee_over_18'] = \is_iterable($normalized_10) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('refereeBiometricsDissimilar', get_object_vars($data)) && null !== ($data->refereeBiometricsDissimilar ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->refereeBiometricsDissimilar, 'json', $context);
            $dataArray['referee_biometrics_dissimilar'] = \is_iterable($normalized_11) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('tamperingSignalsCheck', get_object_vars($data)) && null !== ($data->tamperingSignalsCheck ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->tamperingSignalsCheck, 'json', $context);
            $dataArray['tampering_signals_check'] = \is_iterable($normalized_12) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        if (array_key_exists('matchesIssuerDatabase', get_object_vars($data)) && null !== ($data->matchesIssuerDatabase ?? null)) {
            $normalized_13 = $this->normalizer->normalize($data->matchesIssuerDatabase, 'json', $context);
            $dataArray['matches_issuer_database'] = \is_iterable($normalized_13) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_13) : $normalized_13;
        }
        if (array_key_exists('identifierFormatValid', get_object_vars($data)) && null !== ($data->identifierFormatValid ?? null)) {
            $normalized_14 = $this->normalizer->normalize($data->identifierFormatValid, 'json', $context);
            $dataArray['identifier_format_valid'] = \is_iterable($normalized_14) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_14) : $normalized_14;
        }
        if (array_key_exists('compoundIdentifiersMatch', get_object_vars($data)) && null !== ($data->compoundIdentifiersMatch ?? null)) {
            $normalized_15 = $this->normalizer->normalize($data->compoundIdentifiersMatch, 'json', $context);
            $dataArray['compound_identifiers_match'] = \is_iterable($normalized_15) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_15) : $normalized_15;
        }
        if (array_key_exists('hasNotExpired', get_object_vars($data)) && null !== ($data->hasNotExpired ?? null)) {
            $normalized_16 = $this->normalizer->normalize($data->hasNotExpired, 'json', $context);
            $dataArray['has_not_expired'] = \is_iterable($normalized_16) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_16) : $normalized_16;
        }
        if (array_key_exists('icaoFormatValid', get_object_vars($data)) && null !== ($data->icaoFormatValid ?? null)) {
            $normalized_17 = $this->normalizer->normalize($data->icaoFormatValid, 'json', $context);
            $dataArray['icao_format_valid'] = \is_iterable($normalized_17) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_17) : $normalized_17;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\IdCardValidationApi::class => false];
    }
}