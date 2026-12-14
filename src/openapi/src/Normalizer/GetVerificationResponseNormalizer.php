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
class GetVerificationResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\GetVerificationResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\GetVerificationResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\GetVerificationResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('erased_at', $data) && $data['erased_at'] !== null) {
            $object->erasedAt = $data['erased_at'];
        }
        elseif (\array_key_exists('erased_at', $data)) {
            $object->erasedAt = null;
        }
        if (\array_key_exists('erased_by', $data) && $data['erased_by'] !== null) {
            $object->erasedBy = $data['erased_by'];
        }
        elseif (\array_key_exists('erased_by', $data)) {
            $object->erasedBy = null;
        }
        if (\array_key_exists('expires_at', $data)) {
            $object->expiresAt = $data['expires_at'];
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
        }
        if (\array_key_exists('redirect_url', $data) && $data['redirect_url'] !== null) {
            $object->redirectUrl = $data['redirect_url'];
        }
        elseif (\array_key_exists('redirect_url', $data)) {
            $object->redirectUrl = null;
        }
        if (\array_key_exists('pending_redirect_url', $data) && $data['pending_redirect_url'] !== null) {
            $object->pendingRedirectUrl = $data['pending_redirect_url'];
        }
        elseif (\array_key_exists('pending_redirect_url', $data)) {
            $object->pendingRedirectUrl = null;
        }
        if (\array_key_exists('failure_redirect_url', $data) && $data['failure_redirect_url'] !== null) {
            $object->failureRedirectUrl = $data['failure_redirect_url'];
        }
        elseif (\array_key_exists('failure_redirect_url', $data)) {
            $object->failureRedirectUrl = null;
        }
        if (\array_key_exists('flow_id', $data) && $data['flow_id'] !== null) {
            $object->flowId = $data['flow_id'];
        }
        elseif (\array_key_exists('flow_id', $data)) {
            $object->flowId = null;
        }
        if (\array_key_exists('workflow_id', $data) && $data['workflow_id'] !== null) {
            $object->workflowId = $data['workflow_id'];
        }
        elseif (\array_key_exists('workflow_id', $data)) {
            $object->workflowId = null;
        }
        if (\array_key_exists('external_id', $data) && $data['external_id'] !== null) {
            $object->externalId = $data['external_id'];
        }
        elseif (\array_key_exists('external_id', $data)) {
            $object->externalId = null;
        }
        if (\array_key_exists('identity_profile', $data)) {
            $object->identityProfile = $data['identity_profile'];
        }
        if (\array_key_exists('claim_details', $data)) {
            $object->claimDetails = $this->denormalizer->denormalize($data['claim_details'], \Vouchsafe\OpenAPI\Model\ClaimDetails::class, 'json', $context);
        }
        if (\array_key_exists('checks', $data)) {
            $values = [];
            foreach ($data['checks'] as $value) {
                $value_1 = $value;
                if ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'video_selfie') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail' or $value['outcome'] == 'in_progress')) and \array_key_exists('total_attempts', $value) and \array_key_exists('artefacts', $value) and \array_key_exists('validations', $value)) && ([] !== \array_intersect_key($value, ['total_attempts' => true]) && [] === \array_intersect_key($value, ['reason' => true]))) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'verify_user') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail' or $value['outcome'] == 'in_progress')) and \array_key_exists('validations', $value)) && ([] !== \array_intersect_key($value, ['reason' => true]) && [] === \array_intersect_key($value, ['total_attempts' => true]))) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'verify_email') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail' or $value['outcome'] == 'in_progress')) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\VerifyEmailCheckApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'verify_phone_number') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail' or $value['outcome'] == 'in_progress')) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\VerifyPhoneNumberCheckApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'photo_id') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'unfamiliar_photo_id' or $value['evidence_type'] == 'id_card' or $value['evidence_type'] == 'passport' or $value['evidence_type'] == 'driving_licence' or $value['evidence_type'] == 'young_scot' or $value['evidence_type'] == 'national_entitlement_card' or $value['evidence_type'] == 'national_id' or $value['evidence_type'] == 'citizen_card')) and \array_key_exists('created_at', $value) and \array_key_exists('artefacts', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'supporting_document') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'birth_or_adoption_certificate' or $value['evidence_type'] == 'marriage_certificate' or $value['evidence_type'] == 'naturalisation_or_reg_certificate' or $value['evidence_type'] == 'education_certificate' or $value['evidence_type'] == 'paye_tax_summary' or $value['evidence_type'] == 'payslip' or $value['evidence_type'] == 'pension_annual_statement' or $value['evidence_type'] == 'benefits_letter' or $value['evidence_type'] == 'nhs_letter' or $value['evidence_type'] == 'bank_statement' or $value['evidence_type'] == 'credit_card_statement' or $value['evidence_type'] == 'mortgage_statement' or $value['evidence_type'] == 'insurance_policy_agreement' or $value['evidence_type'] == 'utility_bill' or $value['evidence_type'] == 'mobile_phone_bill' or $value['evidence_type'] == 'hmpps_letter')) and \array_key_exists('created_at', $value) and \array_key_exists('artefacts', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\SupportingDocumentEvidenceItemApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'bank_account') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and (\array_key_exists('evidence_type', $value) and $value['evidence_type'] == 'open_banking') and \array_key_exists('created_at', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\BankAccountEvidenceItemApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'evisa') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'right_to_work' or $value['evidence_type'] == 'right_to_rent' or $value['evidence_type'] == 'immigration_status')) and \array_key_exists('created_at', $value) and \array_key_exists('artefacts', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\EvisaEvidenceItemApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'vouch') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail' or $value['outcome'] == 'in_progress')) and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'professional_referee' or $value['evidence_type'] == 'personal_referee')) and \array_key_exists('created_at', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\RefereeEvidenceItemApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'step_identity') and \array_key_exists('created_at', $value) and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and (\array_key_exists('method', $value) and $value['method'] == 'digital_id') and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'sweden_bank_id' or $value['evidence_type'] == 'one_id' or $value['evidence_type'] == 'yoti' or $value['evidence_type'] == 'nigeria_nin_lookup' or $value['evidence_type'] == 'uk_immigration_status_evisa' or $value['evidence_type'] == 'uk_right_to_rent_evisa' or $value['evidence_type'] == 'uk_right_to_work_evisa')) and \array_key_exists('artefacts', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\StepIdentityDigitalIdApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'step_identity') and \array_key_exists('created_at', $value) and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail' or $value['outcome'] == 'in_progress')) and (\array_key_exists('method', $value) and $value['method'] == 'photo_id') and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'unfamiliar_photo_id' or $value['evidence_type'] == 'id_card' or $value['evidence_type'] == 'passport' or $value['evidence_type'] == 'driving_licence' or $value['evidence_type'] == 'young_scot' or $value['evidence_type'] == 'national_entitlement_card' or $value['evidence_type'] == 'national_id' or $value['evidence_type'] == 'citizen_card')) and \array_key_exists('artefacts', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\StepIdentityPhotoIdApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'step_identity') and \array_key_exists('created_at', $value) and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and (\array_key_exists('method', $value) and $value['method'] == 'vouch') and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'professional_referee' or $value['evidence_type'] == 'personal_referee')) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\StepIdentityVouchApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'step_address') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and \array_key_exists('created_at', $value) and (\array_key_exists('method', $value) and $value['method'] == 'digital_id') and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'sweden_bank_id' or $value['evidence_type'] == 'one_id' or $value['evidence_type'] == 'yoti' or $value['evidence_type'] == 'nigeria_nin_lookup' or $value['evidence_type'] == 'uk_immigration_status_evisa' or $value['evidence_type'] == 'uk_right_to_rent_evisa' or $value['evidence_type'] == 'uk_right_to_work_evisa')) and \array_key_exists('extracted_details', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\StepAddressDigitalIdApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'step_address') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and \array_key_exists('created_at', $value) and (\array_key_exists('method', $value) and $value['method'] == 'credit_reference_agency') and \array_key_exists('extracted_details', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApi::class, 'json', $context);
                } elseif ((is_array($value) and (\array_key_exists('step', $value) and $value['step'] == 'step_address') and (\array_key_exists('outcome', $value) and ($value['outcome'] == 'pass' or $value['outcome'] == 'fail')) and \array_key_exists('created_at', $value) and (\array_key_exists('method', $value) and $value['method'] == 'supporting_document') and (\array_key_exists('evidence_type', $value) and ($value['evidence_type'] == 'birth_or_adoption_certificate' or $value['evidence_type'] == 'marriage_certificate' or $value['evidence_type'] == 'naturalisation_or_reg_certificate' or $value['evidence_type'] == 'education_certificate' or $value['evidence_type'] == 'paye_tax_summary' or $value['evidence_type'] == 'payslip' or $value['evidence_type'] == 'pension_annual_statement' or $value['evidence_type'] == 'benefits_letter' or $value['evidence_type'] == 'nhs_letter' or $value['evidence_type'] == 'bank_statement' or $value['evidence_type'] == 'credit_card_statement' or $value['evidence_type'] == 'mortgage_statement' or $value['evidence_type'] == 'insurance_policy_agreement' or $value['evidence_type'] == 'utility_bill' or $value['evidence_type'] == 'mobile_phone_bill' or $value['evidence_type'] == 'hmpps_letter')) and \array_key_exists('artefacts', $value) and \array_key_exists('extracted_details', $value) and \array_key_exists('validations', $value)) && [] === \array_intersect_key($value, ['total_attempts' => true, 'reason' => true])) {
                    $value_1 = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\StepAddressSupportingDocumentApi::class, 'json', $context);
                }
                $values[] = $value_1;
            }
            $object->checks = $values;
        }
        if (\array_key_exists('enrichments', $data)) {
            $values_1 = [];
            foreach ($data['enrichments'] as $value_2) {
                $value_3 = $value_2;
                if ((is_array($value_2) and (\array_key_exists('check', $value_2) and $value_2['check'] == 'aml_sanctions') and (\array_key_exists('outcome', $value_2) and ($value_2['outcome'] == 'pass' or $value_2['outcome'] == 'fail' or $value_2['outcome'] == 'error')) and \array_key_exists('details', $value_2)) && ($value_2['check'] ?? null) === 'aml_sanctions') {
                    $value_3 = $this->denormalizer->denormalize($value_2, \Vouchsafe\OpenAPI\Model\AmlCheckApi::class, 'json', $context);
                } elseif ((is_array($value_2) and (\array_key_exists('check', $value_2) and $value_2['check'] == 'radar') and (\array_key_exists('outcome', $value_2) and ($value_2['outcome'] == 'pass' or $value_2['outcome'] == 'fail' or $value_2['outcome'] == 'error')) and \array_key_exists('details', $value_2)) && ($value_2['check'] ?? null) === 'radar') {
                    $value_3 = $this->denormalizer->denormalize($value_2, \Vouchsafe\OpenAPI\Model\RadarCheckApi::class, 'json', $context);
                } elseif (is_array($value_2) and (\array_key_exists('check', $value_2) and ($value_2['check'] == 'email_footprint_analysis' or $value_2['check'] == 'phone_footprint_analysis')) and (\array_key_exists('outcome', $value_2) and ($value_2['outcome'] == 'pass' or $value_2['outcome'] == 'fail' or $value_2['outcome'] == 'error')) and \array_key_exists('details', $value_2)) {
                    $value_3 = $this->denormalizer->denormalize($value_2, \Vouchsafe\OpenAPI\Model\OfaCheckApi::class, 'json', $context);
                }
                $values_1[] = $value_3;
            }
            $object->enrichments = $values_1;
        }
        if (\array_key_exists('certified_details', $data)) {
            $object->certifiedDetails = $this->denormalizer->denormalize($data['certified_details'], \Vouchsafe\OpenAPI\Model\CertifiedDetails::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (array_key_exists('erasedAt', get_object_vars($data)) && null !== ($data->erasedAt ?? null)) {
            $dataArray['erased_at'] = $data->erasedAt;
        }
        if (array_key_exists('erasedBy', get_object_vars($data)) && null !== ($data->erasedBy ?? null)) {
            $dataArray['erased_by'] = $data->erasedBy;
        }
        if (!array_key_exists('expiresAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'expiresAt');
        }
        $dataArray['expires_at'] = $data->expiresAt;
        if (!array_key_exists('email', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'email');
        }
        $dataArray['email'] = $data->email;
        if (!array_key_exists('redirectUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'redirectUrl');
        }
        $dataArray['redirect_url'] = $data->redirectUrl;
        if (!array_key_exists('pendingRedirectUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'pendingRedirectUrl');
        }
        $dataArray['pending_redirect_url'] = $data->pendingRedirectUrl;
        if (!array_key_exists('failureRedirectUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'failureRedirectUrl');
        }
        $dataArray['failure_redirect_url'] = $data->failureRedirectUrl;
        if (array_key_exists('flowId', get_object_vars($data)) && null !== ($data->flowId ?? null)) {
            $dataArray['flow_id'] = $data->flowId;
        }
        if (array_key_exists('workflowId', get_object_vars($data)) && null !== ($data->workflowId ?? null)) {
            $dataArray['workflow_id'] = $data->workflowId;
        }
        if (!array_key_exists('externalId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'externalId');
        }
        $dataArray['external_id'] = $data->externalId;
        if (array_key_exists('identityProfile', get_object_vars($data)) && null !== ($data->identityProfile ?? null)) {
            $dataArray['identity_profile'] = $data->identityProfile;
        }
        if (!array_key_exists('claimDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'claimDetails');
        }
        $normalized = $data->claimDetails === null ? null : $this->normalizer->normalize($data->claimDetails, 'json', $context);
        $dataArray['claim_details'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('checks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'checks');
        }
        $values = null;
        if (null !== $data->checks) {
            $values = [];
            foreach ($data->checks as $value) {
                $value_1 = $value;
                if (is_object($value)) {
                    $normalized_1 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
                } elseif (is_object($value)) {
                    $normalized_2 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
                } elseif (is_object($value)) {
                    $normalized_3 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
                } elseif (is_object($value)) {
                    $normalized_4 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
                } elseif (is_object($value)) {
                    $normalized_5 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_5) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
                } elseif (is_object($value)) {
                    $normalized_6 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_6) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
                } elseif (is_object($value)) {
                    $normalized_7 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_7) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
                } elseif (is_object($value)) {
                    $normalized_8 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_8) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
                } elseif (is_object($value)) {
                    $normalized_9 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_9) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
                } elseif (is_object($value)) {
                    $normalized_10 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_10) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_10) : $normalized_10;
                } elseif (is_object($value)) {
                    $normalized_11 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_11) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_11) : $normalized_11;
                } elseif (is_object($value)) {
                    $normalized_12 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_12) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_12) : $normalized_12;
                } elseif (is_object($value)) {
                    $normalized_13 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_13) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_13) : $normalized_13;
                } elseif (is_object($value)) {
                    $normalized_14 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_14) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_14) : $normalized_14;
                } elseif (is_object($value)) {
                    $normalized_15 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_15) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_15) : $normalized_15;
                }
                $values[] = $value_1;
            }
        }
        $dataArray['checks'] = $values;
        if (!array_key_exists('enrichments', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class, 'enrichments');
        }
        $values_1 = null;
        if (null !== $data->enrichments) {
            $values_1 = [];
            foreach ($data->enrichments as $value_2) {
                $value_3 = $value_2;
                if (is_object($value_2)) {
                    $normalized_16 = $this->normalizer->normalize($value_2, 'json', $context);
                    $value_3 = \is_iterable($normalized_16) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_16) : $normalized_16;
                } elseif (is_object($value_2)) {
                    $normalized_17 = $this->normalizer->normalize($value_2, 'json', $context);
                    $value_3 = \is_iterable($normalized_17) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_17) : $normalized_17;
                } elseif (is_object($value_2)) {
                    $normalized_18 = $this->normalizer->normalize($value_2, 'json', $context);
                    $value_3 = \is_iterable($normalized_18) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_18) : $normalized_18;
                }
                $values_1[] = $value_3;
            }
        }
        $dataArray['enrichments'] = $values_1;
        if (array_key_exists('certifiedDetails', get_object_vars($data)) && null !== ($data->certifiedDetails ?? null)) {
            $normalized_19 = $this->normalizer->normalize($data->certifiedDetails, 'json', $context);
            $dataArray['certified_details'] = \is_iterable($normalized_19) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_19) : $normalized_19;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\GetVerificationResponse::class => false];
    }
}