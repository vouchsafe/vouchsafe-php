<?php

namespace Vouchsafe\OpenAPI\V2\Normalizer;

use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \Vouchsafe\OpenAPI\V2\Model\PublicAddress::class => \Vouchsafe\OpenAPI\V2\Normalizer\PublicAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsCheckResult::class => \Vouchsafe\OpenAPI\V2\Normalizer\OfficialRecordsCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2OfficialRecordsReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2OfficialRecordsReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2OfficialRecordsReportChecks::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2OfficialRecordsReportChecksNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\AmlCheckResult::class => \Vouchsafe\OpenAPI\V2\Normalizer\AmlCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2AmlReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2AmlReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2AmlReportChecks::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2AmlReportChecksNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\OnlineFootprintCheckResult::class => \Vouchsafe\OpenAPI\V2\Normalizer\OnlineFootprintCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2OnlineFootprintReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2OnlineFootprintReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2OnlineFootprintReportChecks::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2OnlineFootprintReportChecksNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2AdverseMediaArticle::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2AdverseMediaArticleNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2AdverseMediaReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2AdverseMediaReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2EnrichmentReports::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2EnrichmentReportsNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2Metadata::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2MetadataNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\Risk2MetadataThresholds::class => \Vouchsafe\OpenAPI\V2\Normalizer\Risk2MetadataThresholdsNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\GetRisk2Response::class => \Vouchsafe\OpenAPI\V2\Normalizer\GetRisk2ResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\GetRisk2ResponseAddress::class => \Vouchsafe\OpenAPI\V2\Normalizer\GetRisk2ResponseAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse::class => \Vouchsafe\OpenAPI\V2\Normalizer\ApiErrorResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\ListRisk2Response::class => \Vouchsafe\OpenAPI\V2\Normalizer\ListRisk2ResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\PublicAddressV2::class => \Vouchsafe\OpenAPI\V2\Normalizer\PublicAddressV2Normalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\CheckResult::class => \Vouchsafe\OpenAPI\V2\Normalizer\CheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\OfficialRecordsReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\OfficialRecordsReportChecks::class => \Vouchsafe\OpenAPI\V2\Normalizer\OfficialRecordsReportChecksNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\OnlineFootprintChecksAnyOf::class => \Vouchsafe\OpenAPI\V2\Normalizer\OnlineFootprintChecksAnyOfNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\OnlineFootprintVerificationReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\OnlineFootprintVerificationReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\RecordAmlVerificationChecksCheckResult::class => \Vouchsafe\OpenAPI\V2\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\AmlVerificationReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\AmlVerificationReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskArticle::class => \Vouchsafe\OpenAPI\V2\Normalizer\AdverseMediaRiskArticleNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskReport::class => \Vouchsafe\OpenAPI\V2\Normalizer\AdverseMediaRiskReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\EnrichmentReports::class => \Vouchsafe\OpenAPI\V2\Normalizer\EnrichmentReportsNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\RiskMetadata::class => \Vouchsafe\OpenAPI\V2\Normalizer\RiskMetadataNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\RiskMetadataThresholds::class => \Vouchsafe\OpenAPI\V2\Normalizer\RiskMetadataThresholdsNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\GetRiskResponse::class => \Vouchsafe\OpenAPI\V2\Normalizer\GetRiskResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\GetRiskResponseAddress::class => \Vouchsafe\OpenAPI\V2\Normalizer\GetRiskResponseAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\AccountResponse::class => \Vouchsafe\OpenAPI\V2\Normalizer\AccountResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\CreateAccountRequest::class => \Vouchsafe\OpenAPI\V2\Normalizer\CreateAccountRequestNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\PartialCreateAccountRequest::class => \Vouchsafe\OpenAPI\V2\Normalizer\PartialCreateAccountRequestNormalizer::class,
        
        \Vouchsafe\OpenAPI\V2\Model\RiskPostBody::class => \Vouchsafe\OpenAPI\V2\Normalizer\RiskPostBodyNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Vouchsafe\OpenAPI\V2\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = new $normalizerClass();
        $normalizer->setNormalizer($this->normalizer);
        $normalizer->setDenormalizer($this->denormalizer);
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}