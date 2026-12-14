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
class VideoSelfieCheckApiValidationsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidations::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidations::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidations();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidations::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('face_match', $data)) {
            $object->faceMatch = $this->denormalizer->denormalize($data['face_match'], \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidationsFaceMatch::class, 'json', $context);
            unset($data['face_match']);
        }
        if (\array_key_exists('referee_dissimilarity_check', $data)) {
            $object->refereeDissimilarityCheck = $this->denormalizer->denormalize($data['referee_dissimilarity_check'], \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidationsRefereeDissimilarityCheck::class, 'json', $context);
            unset($data['referee_dissimilarity_check']);
        }
        if (\array_key_exists('liveness_check', $data)) {
            $object->livenessCheck = $this->denormalizer->denormalize($data['liveness_check'], \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidationsLivenessCheck::class, 'json', $context);
            unset($data['liveness_check']);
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
        if (array_key_exists('faceMatch', get_object_vars($data)) && null !== ($data->faceMatch ?? null)) {
            $normalized = $this->normalizer->normalize($data->faceMatch, 'json', $context);
            $dataArray['face_match'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('refereeDissimilarityCheck', get_object_vars($data)) && null !== ($data->refereeDissimilarityCheck ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->refereeDissimilarityCheck, 'json', $context);
            $dataArray['referee_dissimilarity_check'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('livenessCheck', get_object_vars($data)) && null !== ($data->livenessCheck ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->livenessCheck, 'json', $context);
            $dataArray['liveness_check'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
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
        return [\Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidations::class => false];
    }
}