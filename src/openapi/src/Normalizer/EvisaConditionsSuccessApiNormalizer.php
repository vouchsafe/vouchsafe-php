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
class EvisaConditionsSuccessApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('extraction_success', $data) && \is_int($data['extraction_success'])) {
            $data['extraction_success'] = (bool) $data['extraction_success'];
        }
        if (\array_key_exists('extraction_success', $data)) {
            $object->extractionSuccess = $data['extraction_success'];
        }
        if (\array_key_exists('max_weekly_hours', $data) && $data['max_weekly_hours'] !== null) {
            $object->maxWeeklyHours = $data['max_weekly_hours'];
        }
        elseif (\array_key_exists('max_weekly_hours', $data)) {
            $object->maxWeeklyHours = null;
        }
        if (\array_key_exists('no_self_employment', $data) && $data['no_self_employment'] !== null) {
            $object->noSelfEmployment = $data['no_self_employment'];
        }
        elseif (\array_key_exists('no_self_employment', $data)) {
            $object->noSelfEmployment = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('extractionSuccess', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class, 'extractionSuccess');
        }
        $dataArray['extraction_success'] = $data->extractionSuccess;
        if (!array_key_exists('maxWeeklyHours', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class, 'maxWeeklyHours');
        }
        $dataArray['max_weekly_hours'] = $data->maxWeeklyHours;
        if (!array_key_exists('noSelfEmployment', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class, 'noSelfEmployment');
        }
        $dataArray['no_self_employment'] = $data->noSelfEmployment;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class => false];
    }
}