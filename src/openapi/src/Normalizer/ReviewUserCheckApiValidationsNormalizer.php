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
class ReviewUserCheckApiValidationsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('referee_confirmed_photo', $data)) {
            $object->refereeConfirmedPhoto = $this->denormalizer->denormalize($data['referee_confirmed_photo'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
            unset($data['referee_confirmed_photo']);
        }
        if (\array_key_exists('referee_confirmed_date_of_birth', $data)) {
            $object->refereeConfirmedDateOfBirth = $this->denormalizer->denormalize($data['referee_confirmed_date_of_birth'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
            unset($data['referee_confirmed_date_of_birth']);
        }
        if (\array_key_exists('referee_confirmed_name', $data)) {
            $object->refereeConfirmedName = $this->denormalizer->denormalize($data['referee_confirmed_name'], \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class, 'json', $context);
            unset($data['referee_confirmed_name']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('refereeConfirmedPhoto', get_object_vars($data)) && null !== ($data->refereeConfirmedPhoto ?? null)) {
            $normalized = $this->normalizer->normalize($data->refereeConfirmedPhoto, 'json', $context);
            $dataArray['referee_confirmed_photo'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('refereeConfirmedDateOfBirth', get_object_vars($data)) && null !== ($data->refereeConfirmedDateOfBirth ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->refereeConfirmedDateOfBirth, 'json', $context);
            $dataArray['referee_confirmed_date_of_birth'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('refereeConfirmedName', get_object_vars($data)) && null !== ($data->refereeConfirmedName ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->refereeConfirmedName, 'json', $context);
            $dataArray['referee_confirmed_name'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations::class => false];
    }
}