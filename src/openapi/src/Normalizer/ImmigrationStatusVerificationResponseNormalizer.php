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
class ImmigrationStatusVerificationResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\ImmigrationStatusVerificationResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\ImmigrationStatusVerificationResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\ImmigrationStatusVerificationResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('billable', $data) && \is_int($data['billable'])) {
            $data['billable'] = (bool) $data['billable'];
        }
        if (\array_key_exists('verification_method', $data)) {
            $object->verificationMethod = $data['verification_method'];
        }
        if (\array_key_exists('evidence_type', $data)) {
            $object->evidenceType = $data['evidence_type'];
        }
        if (\array_key_exists('outcome', $data)) {
            $object->outcome = $data['outcome'];
        }
        if (\array_key_exists('billable', $data)) {
            $object->billable = $data['billable'];
        }
        if (\array_key_exists('extracted_details', $data)) {
            $value = $data['extracted_details'];
            if (is_array($data['extracted_details'])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails::class, 'json', $context);
            } elseif (is_array($data['extracted_details'])) {
                $value = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\RecordStringNever::class, 'json', $context);
            }
            $object->extractedDetails = $value;
        }
        if (\array_key_exists('artefacts', $data)) {
            $values = [];
            foreach ($data['artefacts'] as $value_1) {
                $values[] = $this->denormalizer->denormalize($value_1, \Vouchsafe\OpenAPI\Model\EvisaArtefact::class, 'json', $context);
            }
            $object->artefacts = $values;
        }
        if (\array_key_exists('validations', $data)) {
            $value_2 = $data['validations'];
            if (is_array($data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\ImmigrationStatusEvisaValidations::class, 'json', $context);
            } elseif (is_array($data['validations'])) {
                $value_2 = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\RecordStringNever::class, 'json', $context);
            }
            $object->validations = $value_2;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['verification_method'] = $data->verificationMethod;
        $dataArray['evidence_type'] = $data->evidenceType;
        $dataArray['outcome'] = $data->outcome;
        $dataArray['billable'] = $data->billable;
        $value = $data->extractedDetails;
        if (is_object($data->extractedDetails)) {
            $normalized = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_1 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $dataArray['extracted_details'] = $value;
        $values = null;
        if (null !== $data->artefacts) {
            $values = [];
            foreach ($data->artefacts as $value_1) {
                $normalized_2 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
        }
        $dataArray['artefacts'] = $values;
        $value_2 = $data->validations;
        if (is_object($data->validations)) {
            $normalized_3 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        } elseif (is_object($data->validations)) {
            $normalized_4 = $this->normalizer->normalize($data->validations, 'json', $context);
            $value_2 = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        $dataArray['validations'] = $value_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\ImmigrationStatusVerificationResponse::class => false];
    }
}