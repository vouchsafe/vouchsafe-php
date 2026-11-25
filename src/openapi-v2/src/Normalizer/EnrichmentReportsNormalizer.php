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
class EnrichmentReportsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\V2\Model\EnrichmentReports::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\V2\Model\EnrichmentReports::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\V2\Model\EnrichmentReports();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('official_records', $data)) {
            $object->setOfficialRecords($this->denormalizer->denormalize($data['official_records'], \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsReport::class, 'json', $context));
        }
        if (\array_key_exists('credit_bureau', $data)) {
            $object->setCreditBureau($this->denormalizer->denormalize($data['credit_bureau'], \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsReport::class, 'json', $context));
        }
        if (\array_key_exists('online_footprint', $data)) {
            $object->setOnlineFootprint($this->denormalizer->denormalize($data['online_footprint'], \Vouchsafe\OpenAPI\V2\Model\OnlineFootprintVerificationReport::class, 'json', $context));
        }
        if (\array_key_exists('aml', $data)) {
            $object->setAml($this->denormalizer->denormalize($data['aml'], \Vouchsafe\OpenAPI\V2\Model\AmlVerificationReport::class, 'json', $context));
        }
        if (\array_key_exists('adverse_media', $data)) {
            $object->setAdverseMedia($this->denormalizer->denormalize($data['adverse_media'], \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskReport::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('officialRecords') && null !== $data->getOfficialRecords()) {
            $dataArray['official_records'] = $data->getOfficialRecords() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getOfficialRecords(), 'json', $context));
        }
        if ($data->isInitialized('creditBureau') && null !== $data->getCreditBureau()) {
            $dataArray['credit_bureau'] = $data->getCreditBureau() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getCreditBureau(), 'json', $context));
        }
        if ($data->isInitialized('onlineFootprint') && null !== $data->getOnlineFootprint()) {
            $dataArray['online_footprint'] = $data->getOnlineFootprint() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getOnlineFootprint(), 'json', $context));
        }
        if ($data->isInitialized('aml') && null !== $data->getAml()) {
            $dataArray['aml'] = $data->getAml() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getAml(), 'json', $context));
        }
        if ($data->isInitialized('adverseMedia') && null !== $data->getAdverseMedia()) {
            $dataArray['adverse_media'] = $data->getAdverseMedia() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getAdverseMedia(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\V2\Model\EnrichmentReports::class => false];
    }
}