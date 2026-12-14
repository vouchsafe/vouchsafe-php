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
class OnlineFootprintVerificationReportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
        }
        if (\array_key_exists('checks', $data)) {
            $value = $data['checks'];
            if (is_array($data['checks']) and \array_key_exists('EMAIL_SCORE', $data['checks'])) {
                $value = $this->denormalizer->denormalize($data['checks'], \Vouchsafe\OpenAPI\Model\OnlineFootprintChecksAnyOf0::class, 'json', $context);
            } elseif (is_array($data['checks']) and \array_key_exists('PHONE_SCORE', $data['checks'])) {
                $value = $this->denormalizer->denormalize($data['checks'], \Vouchsafe\OpenAPI\Model\OnlineFootprintChecksAnyOf1::class, 'json', $context);
            }
            $object->checks = $value;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('state', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class, 'state');
        }
        $dataArray['state'] = $data->state;
        $value = $data->checks;
        if (is_object($data->checks)) {
            $normalized = $this->normalizer->normalize($data->checks, 'json', $context);
            $value = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        } elseif (is_object($data->checks)) {
            $normalized_1 = $this->normalizer->normalize($data->checks, 'json', $context);
            $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $dataArray['checks'] = $value;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class => false];
    }
}