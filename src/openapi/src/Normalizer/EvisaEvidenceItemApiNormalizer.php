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
class EvisaEvidenceItemApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\EvisaEvidenceItemApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\EvisaEvidenceItemApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\EvisaEvidenceItemApi();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('step', $data)) {
            $object->step = $data['step'];
        }
        if (\array_key_exists('outcome', $data)) {
            $object->outcome = $data['outcome'];
        }
        if (\array_key_exists('evidence_type', $data)) {
            $object->evidenceType = $data['evidence_type'];
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('artefacts', $data)) {
            $values = [];
            foreach ($data['artefacts'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\ArtefactApi::class, 'json', $context);
            }
            $object->artefacts = $values;
        }
        if (\array_key_exists('extracted_details', $data)) {
            $value_1 = $data['extracted_details'];
            if (is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('share_code', $data['extracted_details']) and \array_key_exists('reference_number', $data['extracted_details']) and \array_key_exists('immigration_status', $data['extracted_details']) and \array_key_exists('nationality', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issue_date', $data['extracted_details'])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\ImmigrationStatusDetailsApi::class, 'json', $context);
            } elseif (is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('share_code', $data['extracted_details']) and \array_key_exists('reference_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details'])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\RightToWorkDetailsApi::class, 'json', $context);
            } elseif (is_array($data['extracted_details']) and \array_key_exists('first_name', $data['extracted_details']) and \array_key_exists('last_name', $data['extracted_details']) and \array_key_exists('date_of_birth', $data['extracted_details']) and \array_key_exists('share_code', $data['extracted_details']) and \array_key_exists('reference_number', $data['extracted_details']) and \array_key_exists('expiration_date', $data['extracted_details']) and \array_key_exists('issue_date', $data['extracted_details'])) {
                $value_1 = $this->denormalizer->denormalize($data['extracted_details'], \Vouchsafe\OpenAPI\Model\RightToRentDetailsApi::class, 'json', $context);
            }
            $object->extractedDetails = $value_1;
        }
        if (\array_key_exists('validations', $data)) {
            $object->validations = $this->denormalizer->denormalize($data['validations'], \Vouchsafe\OpenAPI\Model\EvisaValidationsApi::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['step'] = $data->step;
        $dataArray['outcome'] = $data->outcome;
        $dataArray['evidence_type'] = $data->evidenceType;
        $dataArray['created_at'] = $data->createdAt;
        $values = null;
        if (null !== $data->artefacts) {
            $values = [];
            foreach ($data->artefacts as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['artefacts'] = $values;
        $value_1 = $data->extractedDetails;
        if (is_object($data->extractedDetails)) {
            $normalized_1 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_2 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        } elseif (is_object($data->extractedDetails)) {
            $normalized_3 = $this->normalizer->normalize($data->extractedDetails, 'json', $context);
            $value_1 = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        $dataArray['extracted_details'] = $value_1;
        $normalized_4 = $data->validations === null ? null : $this->normalizer->normalize($data->validations, 'json', $context);
        $dataArray['validations'] = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\EvisaEvidenceItemApi::class => false];
    }
}