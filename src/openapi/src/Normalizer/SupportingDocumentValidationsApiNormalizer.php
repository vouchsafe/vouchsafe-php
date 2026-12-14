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
class SupportingDocumentValidationsApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('category_match', $data)) {
            $object->categoryMatch = $this->denormalizer->denormalize($data['category_match'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('document_age_valid', $data)) {
            $object->documentAgeValid = $this->denormalizer->denormalize($data['document_age_valid'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('document_unique', $data)) {
            $object->documentUnique = $this->denormalizer->denormalize($data['document_unique'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('date_fields_valid', $data)) {
            $object->dateFieldsValid = $this->denormalizer->denormalize($data['date_fields_valid'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('names_consistent', $data)) {
            $object->namesConsistent = $this->denormalizer->denormalize($data['names_consistent'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('addresses_consistent', $data)) {
            $object->addressesConsistent = $this->denormalizer->denormalize($data['addresses_consistent'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('dates_of_birth_consistent', $data)) {
            $object->datesOfBirthConsistent = $this->denormalizer->denormalize($data['dates_of_birth_consistent'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('referee_biometrics_dissimilar', $data)) {
            $object->refereeBiometricsDissimilar = $this->denormalizer->denormalize($data['referee_biometrics_dissimilar'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('document_complete_and_legible', $data)) {
            $object->documentCompleteAndLegible = $this->denormalizer->denormalize($data['document_complete_and_legible'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('tampering_signals_check', $data)) {
            $object->tamperingSignalsCheck = $this->denormalizer->denormalize($data['tampering_signals_check'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('requiredFieldsExtracted', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi::class, 'requiredFieldsExtracted');
        }
        $normalized = $data->requiredFieldsExtracted === null ? null : $this->normalizer->normalize($data->requiredFieldsExtracted, 'json', $context);
        $dataArray['required_fields_extracted'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('categoryMatch', get_object_vars($data)) && null !== ($data->categoryMatch ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->categoryMatch, 'json', $context);
            $dataArray['category_match'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('documentAgeValid', get_object_vars($data)) && null !== ($data->documentAgeValid ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->documentAgeValid, 'json', $context);
            $dataArray['document_age_valid'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('documentUnique', get_object_vars($data)) && null !== ($data->documentUnique ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->documentUnique, 'json', $context);
            $dataArray['document_unique'] = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('dateFieldsValid', get_object_vars($data)) && null !== ($data->dateFieldsValid ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->dateFieldsValid, 'json', $context);
            $dataArray['date_fields_valid'] = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('namesConsistent', get_object_vars($data)) && null !== ($data->namesConsistent ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->namesConsistent, 'json', $context);
            $dataArray['names_consistent'] = \is_iterable($normalized_5) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('addressesConsistent', get_object_vars($data)) && null !== ($data->addressesConsistent ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->addressesConsistent, 'json', $context);
            $dataArray['addresses_consistent'] = \is_iterable($normalized_6) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('datesOfBirthConsistent', get_object_vars($data)) && null !== ($data->datesOfBirthConsistent ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->datesOfBirthConsistent, 'json', $context);
            $dataArray['dates_of_birth_consistent'] = \is_iterable($normalized_7) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('refereeBiometricsDissimilar', get_object_vars($data)) && null !== ($data->refereeBiometricsDissimilar ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->refereeBiometricsDissimilar, 'json', $context);
            $dataArray['referee_biometrics_dissimilar'] = \is_iterable($normalized_8) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('documentCompleteAndLegible', get_object_vars($data)) && null !== ($data->documentCompleteAndLegible ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->documentCompleteAndLegible, 'json', $context);
            $dataArray['document_complete_and_legible'] = \is_iterable($normalized_9) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('tamperingSignalsCheck', get_object_vars($data)) && null !== ($data->tamperingSignalsCheck ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->tamperingSignalsCheck, 'json', $context);
            $dataArray['tampering_signals_check'] = \is_iterable($normalized_10) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi::class => false];
    }
}