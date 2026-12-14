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
class BankAccountValidationsApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\BankAccountValidationsApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('has_recent_transactions', $data)) {
            $object->hasRecentTransactions = $this->denormalizer->denormalize($data['has_recent_transactions'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('non_zero_balance', $data)) {
            $object->nonZeroBalance = $this->denormalizer->denormalize($data['non_zero_balance'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('names_consistent', $data)) {
            $object->namesConsistent = $this->denormalizer->denormalize($data['names_consistent'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        if (\array_key_exists('referee_biometrics_dissimilar', $data)) {
            $object->refereeBiometricsDissimilar = $this->denormalizer->denormalize($data['referee_biometrics_dissimilar'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('requiredFieldsExtracted', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class, 'requiredFieldsExtracted');
        }
        $normalized = $data->requiredFieldsExtracted === null ? null : $this->normalizer->normalize($data->requiredFieldsExtracted, 'json', $context);
        $dataArray['required_fields_extracted'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('hasRecentTransactions', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class, 'hasRecentTransactions');
        }
        $normalized_1 = $data->hasRecentTransactions === null ? null : $this->normalizer->normalize($data->hasRecentTransactions, 'json', $context);
        $dataArray['has_recent_transactions'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (!array_key_exists('nonZeroBalance', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class, 'nonZeroBalance');
        }
        $normalized_2 = $data->nonZeroBalance === null ? null : $this->normalizer->normalize($data->nonZeroBalance, 'json', $context);
        $dataArray['non_zero_balance'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (array_key_exists('namesConsistent', get_object_vars($data)) && null !== ($data->namesConsistent ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->namesConsistent, 'json', $context);
            $dataArray['names_consistent'] = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('refereeBiometricsDissimilar', get_object_vars($data)) && null !== ($data->refereeBiometricsDissimilar ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->refereeBiometricsDissimilar, 'json', $context);
            $dataArray['referee_biometrics_dissimilar'] = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class => false];
    }
}