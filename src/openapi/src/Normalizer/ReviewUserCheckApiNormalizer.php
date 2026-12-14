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
class ReviewUserCheckApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\ReviewUserCheckApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('reason', $data)) {
            $object->reason = $data['reason'];
        }
        if (\array_key_exists('validations', $data)) {
            $object->validations = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('step', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class, 'step');
        }
        $dataArray['step'] = $data->step;
        if (!array_key_exists('outcome', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class, 'outcome');
        }
        $dataArray['outcome'] = $data->outcome;
        if (array_key_exists('reason', get_object_vars($data)) && null !== ($data->reason ?? null)) {
            $dataArray['reason'] = $data->reason;
        }
        if (!array_key_exists('validations', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class, 'validations');
        }
        $normalized = $data->validations === null ? null : $this->normalizer->normalize($data->validations, 'json', $context);
        $dataArray['validations'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class => false];
    }
}