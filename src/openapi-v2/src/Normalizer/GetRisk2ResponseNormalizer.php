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
class GetRisk2ResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\V2\Model\GetRisk2Response::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\V2\Model\GetRisk2Response::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\V2\Model\GetRisk2Response();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('risk_score', $data) && \is_int($data['risk_score'])) {
            $data['risk_score'] = (float) $data['risk_score'];
        }
        if (\array_key_exists('billable', $data) && \is_int($data['billable'])) {
            $data['billable'] = (bool) $data['billable'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('account', $data) && $data['account'] !== null) {
            $object->setAccount($data['account']);
        }
        elseif (\array_key_exists('account', $data) && $data['account'] === null) {
            $object->setAccount(null);
        }
        if (\array_key_exists('team_id', $data)) {
            $object->setTeamId($data['team_id']);
        }
        if (\array_key_exists('enrichments', $data)) {
            $values = [];
            foreach ($data['enrichments'] as $value) {
                $values[] = $value;
            }
            $object->setEnrichments($values);
        }
        if (\array_key_exists('first_name', $data)) {
            $object->setFirstName($data['first_name']);
        }
        if (\array_key_exists('last_name', $data)) {
            $object->setLastName($data['last_name']);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->setAddress($this->denormalizer->denormalize($data['address'], \Vouchsafe\OpenAPI\V2\Model\GetRisk2ResponseAddress::class, 'json', $context));
        }
        elseif (\array_key_exists('address', $data) && $data['address'] === null) {
            $object->setAddress(null);
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->setDateOfBirth($data['date_of_birth']);
        }
        if (\array_key_exists('email', $data)) {
            $object->setEmail($data['email']);
        }
        if (\array_key_exists('phone', $data)) {
            $object->setPhone($data['phone']);
        }
        if (\array_key_exists('risk_score', $data)) {
            $object->setRiskScore($data['risk_score']);
        }
        if (\array_key_exists('recommendation', $data)) {
            $object->setRecommendation($data['recommendation']);
        }
        if (\array_key_exists('trust_signals', $data)) {
            $values_1 = [];
            foreach ($data['trust_signals'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setTrustSignals($values_1);
        }
        if (\array_key_exists('fraud_signals', $data)) {
            $values_2 = [];
            foreach ($data['fraud_signals'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setFraudSignals($values_2);
        }
        if (\array_key_exists('enrichment_reports', $data)) {
            $object->setEnrichmentReports($this->denormalizer->denormalize($data['enrichment_reports'], \Vouchsafe\OpenAPI\V2\Model\Risk2EnrichmentReports::class, 'json', $context));
        }
        if (\array_key_exists('metadata', $data)) {
            $object->setMetadata($this->denormalizer->denormalize($data['metadata'], \Vouchsafe\OpenAPI\V2\Model\Risk2Metadata::class, 'json', $context));
        }
        if (\array_key_exists('billable', $data)) {
            $object->setBillable($data['billable']);
        }
        if (\array_key_exists('alerts_enabled_at', $data) && $data['alerts_enabled_at'] !== null) {
            $object->setAlertsEnabledAt($data['alerts_enabled_at']);
        }
        elseif (\array_key_exists('alerts_enabled_at', $data) && $data['alerts_enabled_at'] === null) {
            $object->setAlertsEnabledAt(null);
        }
        if (\array_key_exists('created_at', $data)) {
            $object->setCreatedAt($data['created_at']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['account'] = $data->getAccount();
        $dataArray['team_id'] = $data->getTeamId();
        $values = [];
        foreach ($data->getEnrichments() as $value) {
            $values[] = $value;
        }
        $dataArray['enrichments'] = $values;
        $dataArray['first_name'] = $data->getFirstName();
        $dataArray['last_name'] = $data->getLastName();
        $dataArray['address'] = $data->getAddress() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getAddress(), 'json', $context));
        $dataArray['date_of_birth'] = $data->getDateOfBirth();
        $dataArray['email'] = $data->getEmail();
        if ($data->isInitialized('phone') && null !== $data->getPhone()) {
            $dataArray['phone'] = $data->getPhone();
        }
        $dataArray['risk_score'] = $data->getRiskScore();
        $dataArray['recommendation'] = $data->getRecommendation();
        $values_1 = [];
        foreach ($data->getTrustSignals() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['trust_signals'] = $values_1;
        $values_2 = [];
        foreach ($data->getFraudSignals() as $value_2) {
            $values_2[] = $value_2;
        }
        $dataArray['fraud_signals'] = $values_2;
        if ($data->isInitialized('enrichmentReports') && null !== $data->getEnrichmentReports()) {
            $dataArray['enrichment_reports'] = $data->getEnrichmentReports() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getEnrichmentReports(), 'json', $context));
        }
        $dataArray['metadata'] = $data->getMetadata() === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($data->getMetadata(), 'json', $context));
        $dataArray['billable'] = $data->getBillable();
        $dataArray['alerts_enabled_at'] = $data->getAlertsEnabledAt();
        $dataArray['created_at'] = $data->getCreatedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\V2\Model\GetRisk2Response::class => false];
    }
}