<?php

namespace Vouchsafe\OpenAPI\V2\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class Risk2OfficialRecordsReportChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\V2\Model\Risk2OfficialRecordsReportChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\V2\Model\Risk2OfficialRecordsReportChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\V2\Model\Risk2OfficialRecordsReportChecks();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('RESIDENCY_MATCH', $data)) {
            $object->setRESIDENCYMATCH($this->denormalizer->denormalize($data['RESIDENCY_MATCH'], \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsCheckResult::class, 'json', $context));
            unset($data['RESIDENCY_MATCH']);
        }
        if (\array_key_exists('IDENTITY_MATCH', $data)) {
            $object->setIDENTITYMATCH($this->denormalizer->denormalize($data['IDENTITY_MATCH'], \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsCheckResult::class, 'json', $context));
            unset($data['IDENTITY_MATCH']);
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
        $dataArray['RESIDENCY_MATCH'] = $data->getRESIDENCYMATCH() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getRESIDENCYMATCH(), 'json', $context));
        $dataArray['IDENTITY_MATCH'] = $data->getIDENTITYMATCH() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getIDENTITYMATCH(), 'json', $context));
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\V2\Model\Risk2OfficialRecordsReportChecks::class => false];
    }
}