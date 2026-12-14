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
class RightToWorkExtractedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\RightToWorkExtractedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\RightToWorkExtractedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\RightToWorkExtractedDetails();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\RightToWorkExtractedDetails::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('first_name', $data)) {
            $object->firstName = $data['first_name'];
        }
        if (\array_key_exists('last_name', $data)) {
            $object->lastName = $data['last_name'];
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        if (\array_key_exists('share_code', $data)) {
            $object->shareCode = $data['share_code'];
        }
        if (\array_key_exists('reference_number', $data)) {
            $object->referenceNumber = $data['reference_number'];
        }
        if (\array_key_exists('expiration_date', $data) && $data['expiration_date'] !== null) {
            $object->expirationDate = $data['expiration_date'];
        }
        elseif (\array_key_exists('expiration_date', $data)) {
            $object->expirationDate = null;
        }
        if (\array_key_exists('evisa_conditions', $data)) {
            $value = $data['evisa_conditions'];
            if ((is_array($data['evisa_conditions']) and (\array_key_exists('extraction_success', $data['evisa_conditions']) and $data['evisa_conditions']['extraction_success'] == '1') and \array_key_exists('max_weekly_hours', $data['evisa_conditions']) and \array_key_exists('no_self_employment', $data['evisa_conditions'])) && [] !== \array_intersect_key($data['evisa_conditions'], ['max_weekly_hours' => true, 'no_self_employment' => true])) {
                $value = $this->denormalizer->denormalize($data['evisa_conditions'], \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccess::class, 'json', $context);
            } elseif ((is_array($data['evisa_conditions']) and (\array_key_exists('extraction_success', $data['evisa_conditions']) and $data['evisa_conditions']['extraction_success'] == '')) && [] === \array_intersect_key($data['evisa_conditions'], ['max_weekly_hours' => true, 'no_self_employment' => true])) {
                $value = $this->denormalizer->denormalize($data['evisa_conditions'], \Vouchsafe\OpenAPI\Model\EvisaConditionsFailed::class, 'json', $context);
            }
            $object->evisaConditions = $value;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('firstName', get_object_vars($data)) && null !== ($data->firstName ?? null)) {
            $dataArray['first_name'] = $data->firstName;
        }
        if (array_key_exists('lastName', get_object_vars($data)) && null !== ($data->lastName ?? null)) {
            $dataArray['last_name'] = $data->lastName;
        }
        if (array_key_exists('dateOfBirth', get_object_vars($data)) && null !== ($data->dateOfBirth ?? null)) {
            $dataArray['date_of_birth'] = $data->dateOfBirth;
        }
        if (array_key_exists('shareCode', get_object_vars($data)) && null !== ($data->shareCode ?? null)) {
            $dataArray['share_code'] = $data->shareCode;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $dataArray['reference_number'] = $data->referenceNumber;
        }
        if (array_key_exists('expirationDate', get_object_vars($data)) && null !== ($data->expirationDate ?? null)) {
            $dataArray['expiration_date'] = $data->expirationDate;
        }
        if (array_key_exists('evisaConditions', get_object_vars($data)) && null !== ($data->evisaConditions ?? null)) {
            $value = $data->evisaConditions;
            if (is_object($data->evisaConditions)) {
                $normalized = $this->normalizer->normalize($data->evisaConditions, 'json', $context);
                $value = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->evisaConditions)) {
                $normalized_1 = $this->normalizer->normalize($data->evisaConditions, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['evisa_conditions'] = $value;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\RightToWorkExtractedDetails::class => false];
    }
}