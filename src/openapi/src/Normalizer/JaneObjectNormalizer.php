<?php

namespace Vouchsafe\OpenAPI\Normalizer;

use Vouchsafe\OpenAPI\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\Runtime\Normalizer\ValidatorTrait;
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
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedAddress::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentExtractedAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RecordStringNever::class => \Vouchsafe\OpenAPI\Normalizer\RecordStringNeverNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RequiredFieldsExtractedResult::class => \Vouchsafe\OpenAPI\Normalizer\RequiredFieldsExtractedResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CategoryMatchResult::class => \Vouchsafe\OpenAPI\Normalizer\CategoryMatchResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DocumentAgeValidResult::class => \Vouchsafe\OpenAPI\Normalizer\DocumentAgeValidResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DocumentCompleteAndLegibleResult::class => \Vouchsafe\OpenAPI\Normalizer\DocumentCompleteAndLegibleResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\TamperingSignalsCheckResult::class => \Vouchsafe\OpenAPI\Normalizer\TamperingSignalsCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentValidations::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ApiErrorResponse::class => \Vouchsafe\OpenAPI\Normalizer\ApiErrorResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PassportExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\PassportExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NationalIdExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\NationalIdExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DrivingLicenceExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PASSCardExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\PASSCardExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\Pass::class => \Vouchsafe\OpenAPI\Normalizer\PassNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailFailedReasonMRZNOTTD3OrFailedReasonINCOMPLETEMRZDATA::class => \Vouchsafe\OpenAPI\Normalizer\FailFailedReasonMRZNOTTD3OrFailedReasonINCOMPLETEMRZDATANormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailMrzPhotoIdFailedReason::class => \Vouchsafe\OpenAPI\Normalizer\FailMrzPhotoIdFailedReasonNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOf::class => \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadata::class => \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadataNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailSpecimenErrorCode::class => \Vouchsafe\OpenAPI\Normalizer\FailSpecimenErrorCodeNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class => \Vouchsafe\OpenAPI\Normalizer\FailTamperingErrorCodeNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ScoreCheckDocumentDimensionsErrorCodeAnyOf::class => \Vouchsafe\OpenAPI\Normalizer\ScoreCheckDocumentDimensionsErrorCodeAnyOfNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailDocumentFaceErrorCode::class => \Vouchsafe\OpenAPI\Normalizer\FailDocumentFaceErrorCodeNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ScoreCheckFaceMatchErrorCodeAnyOf::class => \Vouchsafe\OpenAPI\Normalizer\ScoreCheckFaceMatchErrorCodeAnyOfNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PassportValidation::class => \Vouchsafe\OpenAPI\Normalizer\PassportValidationNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailFailedReasonMRZNOTTD1OrFailedReasonINCOMPLETEMRZDATA::class => \Vouchsafe\OpenAPI\Normalizer\FailFailedReasonMRZNOTTD1OrFailedReasonINCOMPLETEMRZDATANormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NationalIdValidation::class => \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailDrivingLicenceFailedReason::class => \Vouchsafe\OpenAPI\Normalizer\FailDrivingLicenceFailedReasonNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DrivingLicenceValidation::class => \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailPASSCardFailedReason::class => \Vouchsafe\OpenAPI\Normalizer\FailPASSCardFailedReasonNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CompoundIdentifiersCheckPASSCardFailedReasonAnyOf::class => \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfMetadata::class => \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfMetadataNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PASSCardValidation::class => \Vouchsafe\OpenAPI\Normalizer\PASSCardValidationNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FailUnfamiliarPhotoIdFailedReason::class => \Vouchsafe\OpenAPI\Normalizer\FailUnfamiliarPhotoIdFailedReasonNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdValidation::class => \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PhotoIdVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\PhotoIdVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaArtefact::class => \Vouchsafe\OpenAPI\Normalizer\EvisaArtefactNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaExistsResult::class => \Vouchsafe\OpenAPI\Normalizer\EvisaExistsResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaRequiredFieldsExtractedResult::class => \Vouchsafe\OpenAPI\Normalizer\EvisaRequiredFieldsExtractedResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusEvisaStartedResult::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaStartedResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusEvisaNotExpiredResult::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaNotExpiredResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusEvisaValidations::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccess::class => \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsSuccessNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaConditionsFailed::class => \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsFailedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToWorkExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\RightToWorkExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaStartedResult::class => \Vouchsafe\OpenAPI\Normalizer\EvisaStartedResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaNotExpiredResult::class => \Vouchsafe\OpenAPI\Normalizer\EvisaNotExpiredResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaValidations::class => \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToWorkVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\RightToWorkVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToRentExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\RightToRentExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToRentVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\RightToRentVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusInput::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusInputPayload::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusInputPayloadNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToWorkInput::class => \Vouchsafe\OpenAPI\Normalizer\RightToWorkInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToWorkInputPayload::class => \Vouchsafe\OpenAPI\Normalizer\RightToWorkInputPayloadNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToRentInput::class => \Vouchsafe\OpenAPI\Normalizer\RightToRentInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToRentInputPayload::class => \Vouchsafe\OpenAPI\Normalizer\RightToRentInputPayloadNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RequestVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\RequestVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AddressClaimInput::class => \Vouchsafe\OpenAPI\Normalizer\AddressClaimInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RequestVerificationInput::class => \Vouchsafe\OpenAPI\Normalizer\RequestVerificationInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\Verification::class => \Vouchsafe\OpenAPI\Normalizer\VerificationNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\Address::class => \Vouchsafe\OpenAPI\Normalizer\AddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ClaimDetails::class => \Vouchsafe\OpenAPI\Normalizer\ClaimDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ClaimDetailsAddress::class => \Vouchsafe\OpenAPI\Normalizer\ClaimDetailsAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ArtefactApi::class => \Vouchsafe\OpenAPI\Normalizer\ArtefactApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidations::class => \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidationsFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidationsRefereeDissimilarityCheck::class => \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsRefereeDissimilarityCheckNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VideoSelfieCheckApiValidationsLivenessCheck::class => \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsLivenessCheckNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyEmailCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyEmailCheckApiValidations::class => \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyEmailCheckApiValidationsEmailVerified::class => \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiValidationsEmailVerifiedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyPhoneNumberCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyPhoneNumberCheckApiValidations::class => \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyPhoneNumberCheckApiValidationsPhoneVerified::class => \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiValidationsPhoneVerifiedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ValidationOutcomeApi::class => \Vouchsafe\OpenAPI\Normalizer\ValidationOutcomeApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ReviewUserCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\ReviewUserCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ReviewUserCheckApiValidations::class => \Vouchsafe\OpenAPI\Normalizer\ReviewUserCheckApiValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CitizenCardDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\CitizenCardDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PassportDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\PassportDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DrivingLicenceDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\YoungScotDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\YoungScotDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NecDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\NecDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NationalIdDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\NationalIdDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PassportValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PassportValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PassportValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DrivingLicenceValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DrivingLicenceValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DrivingLicenceValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NationalIdValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NationalIdValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NationalIdValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CitizenCardValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CitizenCardValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CitizenCardValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\YoungScotValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\YoungScotValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\YoungScotValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NecValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\NecValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NecValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\NecValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\NecValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\NecValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\IdCardValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\IdCardValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\IdCardValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdValidationApi::class => \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdValidationApiDocumentBordersDetected::class => \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiDocumentBordersDetectedNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\UnfamiliarPhotoIdValidationApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PhotoIdEvidenceItemApi::class => \Vouchsafe\OpenAPI\Normalizer\PhotoIdEvidenceItemApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AddressDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\AddressDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentDetailsApiAddress::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentDetailsApiAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentValidationsApi::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentValidationsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SupportingDocumentEvidenceItemApi::class => \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentEvidenceItemApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\TransactionDataApi::class => \Vouchsafe\OpenAPI\Normalizer\TransactionDataApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\BankAccountDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\BankAccountDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\BankAccountDetailsApiTransactionData::class => \Vouchsafe\OpenAPI\Normalizer\BankAccountDetailsApiTransactionDataNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\BankAccountValidationsApi::class => \Vouchsafe\OpenAPI\Normalizer\BankAccountValidationsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\BankAccountEvidenceItemApi::class => \Vouchsafe\OpenAPI\Normalizer\BankAccountEvidenceItemApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ImmigrationStatusDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class => \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsSuccessApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaConditionsFailedApi::class => \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsFailedApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToWorkDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\RightToWorkDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RightToRentDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\RightToRentDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaValidationsApi::class => \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaValidationsApiFaceMatch::class => \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsApiFaceMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\EvisaEvidenceItemApi::class => \Vouchsafe\OpenAPI\Normalizer\EvisaEvidenceItemApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VouchDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\VouchDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VouchValidationsApi::class => \Vouchsafe\OpenAPI\Normalizer\VouchValidationsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RefereeEvidenceItemApi::class => \Vouchsafe\OpenAPI\Normalizer\RefereeEvidenceItemApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class => \Vouchsafe\OpenAPI\Normalizer\DigitalIdExtractedDetailsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApiAddress::class => \Vouchsafe\OpenAPI\Normalizer\DigitalIdExtractedDetailsApiAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DigitalIdValidationsApi::class => \Vouchsafe\OpenAPI\Normalizer\DigitalIdValidationsApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepIdentityDigitalIdApi::class => \Vouchsafe\OpenAPI\Normalizer\StepIdentityDigitalIdApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepIdentityPhotoIdApi::class => \Vouchsafe\OpenAPI\Normalizer\StepIdentityPhotoIdApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepIdentityVouchApi::class => \Vouchsafe\OpenAPI\Normalizer\StepIdentityVouchApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressDigitalIdApi::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressDigitalIdApiExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressDigitalIdApiExtractedDetailsAddress::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiExtractedDetailsAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApi::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetails::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiExtractedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetailsAddress::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiExtractedDetailsAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\StepAddressSupportingDocumentApi::class => \Vouchsafe\OpenAPI\Normalizer\StepAddressSupportingDocumentApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AmlMatchApi::class => \Vouchsafe\OpenAPI\Normalizer\AmlMatchApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AmlMatchApiProperties::class => \Vouchsafe\OpenAPI\Normalizer\AmlMatchApiPropertiesNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AmlCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\AmlCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AmlCheckApiDetails::class => \Vouchsafe\OpenAPI\Normalizer\AmlCheckApiDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\OfaCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\OfaCheckApiDetails::class => \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\OfaCheckApiDetailsSignals::class => \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiDetailsSignalsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RadarCheckApi::class => \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RadarCheckApiDetails::class => \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RadarCheckApiDetailsValidations::class => \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsValidationsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RadarCheckApiDetailsValidationsNoKnownFraudsterMatch::class => \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsValidationsNoKnownFraudsterMatchNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CertifiedDetails::class => \Vouchsafe\OpenAPI\Normalizer\CertifiedDetailsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\GetVerificationResponse::class => \Vouchsafe\OpenAPI\Normalizer\GetVerificationResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CreateTeamResponse::class => \Vouchsafe\OpenAPI\Normalizer\CreateTeamResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CreateTeamResponseCredentials::class => \Vouchsafe\OpenAPI\Normalizer\CreateTeamResponseCredentialsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CreateTeamInput::class => \Vouchsafe\OpenAPI\Normalizer\CreateTeamInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\Team::class => \Vouchsafe\OpenAPI\Normalizer\TeamNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PublicAddress::class => \Vouchsafe\OpenAPI\Normalizer\PublicAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CheckResult::class => \Vouchsafe\OpenAPI\Normalizer\CheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RecordCreditBureauVerificationChecksCheckResult::class => \Vouchsafe\OpenAPI\Normalizer\RecordCreditBureauVerificationChecksCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CreditBureauVerificationReport::class => \Vouchsafe\OpenAPI\Normalizer\CreditBureauVerificationReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\OnlineFootprintChecksAnyOf::class => \Vouchsafe\OpenAPI\Normalizer\OnlineFootprintChecksAnyOfNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class => \Vouchsafe\OpenAPI\Normalizer\OnlineFootprintVerificationReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RecordAmlVerificationChecksCheckResult::class => \Vouchsafe\OpenAPI\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AmlVerificationReport::class => \Vouchsafe\OpenAPI\Normalizer\AmlVerificationReportNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\RecordStringUnknown::class => \Vouchsafe\OpenAPI\Normalizer\RecordStringUnknownNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class => \Vouchsafe\OpenAPI\Normalizer\SmartLookupMetadataApiNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApiThresholds::class => \Vouchsafe\OpenAPI\Normalizer\SmartLookupMetadataApiThresholdsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class => \Vouchsafe\OpenAPI\Normalizer\GetSmartLookupResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\GetSmartLookupResponseAddress::class => \Vouchsafe\OpenAPI\Normalizer\GetSmartLookupResponseAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AddressInput::class => \Vouchsafe\OpenAPI\Normalizer\AddressInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SmartLookupInput::class => \Vouchsafe\OpenAPI\Normalizer\SmartLookupInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\SmartLookupInputThresholds::class => \Vouchsafe\OpenAPI\Normalizer\SmartLookupInputThresholdsNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PostcodeFormattedAddress::class => \Vouchsafe\OpenAPI\Normalizer\PostcodeFormattedAddressNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\PostcodeResponse::class => \Vouchsafe\OpenAPI\Normalizer\PostcodeResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\Flow::class => \Vouchsafe\OpenAPI\Normalizer\FlowNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\CoverageItem::class => \Vouchsafe\OpenAPI\Normalizer\CoverageItemNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AuthenticateResponse::class => \Vouchsafe\OpenAPI\Normalizer\AuthenticateResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AuthenticateInput::class => \Vouchsafe\OpenAPI\Normalizer\AuthenticateInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\GetArtefactsResponse::class => \Vouchsafe\OpenAPI\Normalizer\GetArtefactsResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AlertAccountResponse::class => \Vouchsafe\OpenAPI\Normalizer\AlertAccountResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ListAlertAccountsResponse::class => \Vouchsafe\OpenAPI\Normalizer\ListAlertAccountsResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\DatasetReference::class => \Vouchsafe\OpenAPI\Normalizer\DatasetReferenceNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AlertMatchResponse::class => \Vouchsafe\OpenAPI\Normalizer\AlertMatchResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AMLAlertResponse::class => \Vouchsafe\OpenAPI\Normalizer\AMLAlertResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\FraudBlocklistAlertResponse::class => \Vouchsafe\OpenAPI\Normalizer\FraudBlocklistAlertResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AlertAccountDetailResponse::class => \Vouchsafe\OpenAPI\Normalizer\AlertAccountDetailResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ToggleAlertsResponse::class => \Vouchsafe\OpenAPI\Normalizer\ToggleAlertsResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\ToggleAlertsInput::class => \Vouchsafe\OpenAPI\Normalizer\ToggleAlertsInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AcknowledgeAlertResponse::class => \Vouchsafe\OpenAPI\Normalizer\AcknowledgeAlertResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AdverseMediaArticle::class => \Vouchsafe\OpenAPI\Normalizer\AdverseMediaArticleNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AdverseMediaResponse::class => \Vouchsafe\OpenAPI\Normalizer\AdverseMediaResponseNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\AdverseMediaInput::class => \Vouchsafe\OpenAPI\Normalizer\AdverseMediaInputNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifySupportingDocumentsPostBody::class => \Vouchsafe\OpenAPI\Normalizer\VerifySupportingDocumentsPostBodyNormalizer::class,
        
        \Vouchsafe\OpenAPI\Model\VerifyPhotoIdPostBody::class => \Vouchsafe\OpenAPI\Normalizer\VerifyPhotoIdPostBodyNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Vouchsafe\OpenAPI\Runtime\Normalizer\ReferenceNormalizer::class,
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
        $normalizer = match ($normalizerClass) {
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentExtractedAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentExtractedAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RecordStringNeverNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RecordStringNeverNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RequiredFieldsExtractedResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RequiredFieldsExtractedResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CategoryMatchResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CategoryMatchResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DocumentAgeValidResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DocumentAgeValidResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DocumentCompleteAndLegibleResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DocumentCompleteAndLegibleResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\TamperingSignalsCheckResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\TamperingSignalsCheckResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ApiErrorResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ApiErrorResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassportExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassportExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NationalIdExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NationalIdExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PASSCardExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PASSCardExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailFailedReasonMRZNOTTD3OrFailedReasonINCOMPLETEMRZDATANormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailFailedReasonMRZNOTTD3OrFailedReasonINCOMPLETEMRZDATANormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailMrzPhotoIdFailedReasonNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailMrzPhotoIdFailedReasonNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadataNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadataNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailSpecimenErrorCodeNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailSpecimenErrorCodeNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailTamperingErrorCodeNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailTamperingErrorCodeNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ScoreCheckDocumentDimensionsErrorCodeAnyOfNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ScoreCheckDocumentDimensionsErrorCodeAnyOfNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailDocumentFaceErrorCodeNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailDocumentFaceErrorCodeNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ScoreCheckFaceMatchErrorCodeAnyOfNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ScoreCheckFaceMatchErrorCodeAnyOfNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassportValidationNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassportValidationNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailFailedReasonMRZNOTTD1OrFailedReasonINCOMPLETEMRZDATANormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailFailedReasonMRZNOTTD1OrFailedReasonINCOMPLETEMRZDATANormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailDrivingLicenceFailedReasonNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailDrivingLicenceFailedReasonNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailPASSCardFailedReasonNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailPASSCardFailedReasonNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfMetadataNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CompoundIdentifiersCheckPASSCardFailedReasonAnyOfMetadataNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PASSCardValidationNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PASSCardValidationNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FailUnfamiliarPhotoIdFailedReasonNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FailUnfamiliarPhotoIdFailedReasonNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PhotoIdVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PhotoIdVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaArtefactNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaArtefactNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaExistsResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaExistsResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaRequiredFieldsExtractedResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaRequiredFieldsExtractedResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaStartedResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaStartedResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaNotExpiredResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaNotExpiredResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusEvisaValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsSuccessNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsSuccessNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsFailedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsFailedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToWorkExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToWorkExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaStartedResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaStartedResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaNotExpiredResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaNotExpiredResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToWorkVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToWorkVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToRentExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToRentExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToRentVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToRentVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusInputPayloadNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusInputPayloadNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToWorkInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToWorkInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToWorkInputPayloadNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToWorkInputPayloadNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToRentInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToRentInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToRentInputPayloadNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToRentInputPayloadNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RequestVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RequestVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AddressClaimInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AddressClaimInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RequestVerificationInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RequestVerificationInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerificationNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerificationNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ClaimDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ClaimDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ClaimDetailsAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ClaimDetailsAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ArtefactApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ArtefactApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsRefereeDissimilarityCheckNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsRefereeDissimilarityCheckNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsLivenessCheckNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VideoSelfieCheckApiValidationsLivenessCheckNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiValidationsEmailVerifiedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyEmailCheckApiValidationsEmailVerifiedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiValidationsPhoneVerifiedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyPhoneNumberCheckApiValidationsPhoneVerifiedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ValidationOutcomeApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ValidationOutcomeApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ReviewUserCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ReviewUserCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ReviewUserCheckApiValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ReviewUserCheckApiValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CitizenCardDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CitizenCardDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassportDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassportDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\YoungScotDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\YoungScotDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NecDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NecDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NationalIdDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NationalIdDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PassportValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DrivingLicenceValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NationalIdValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CitizenCardValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\YoungScotValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NecValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NecValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NecValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NecValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\NecValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\NecValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\IdCardValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiDocumentBordersDetectedNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiDocumentBordersDetectedNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\UnfamiliarPhotoIdValidationApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PhotoIdEvidenceItemApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PhotoIdEvidenceItemApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AddressDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AddressDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentDetailsApiAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentDetailsApiAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentValidationsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentValidationsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentEvidenceItemApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SupportingDocumentEvidenceItemApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\TransactionDataApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\TransactionDataApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\BankAccountDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\BankAccountDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\BankAccountDetailsApiTransactionDataNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\BankAccountDetailsApiTransactionDataNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\BankAccountValidationsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\BankAccountValidationsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\BankAccountEvidenceItemApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\BankAccountEvidenceItemApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ImmigrationStatusDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsSuccessApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsSuccessApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsFailedApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaConditionsFailedApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToWorkDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToWorkDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RightToRentDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RightToRentDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsApiFaceMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaValidationsApiFaceMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\EvisaEvidenceItemApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\EvisaEvidenceItemApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VouchDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VouchDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VouchValidationsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VouchValidationsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RefereeEvidenceItemApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RefereeEvidenceItemApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DigitalIdExtractedDetailsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DigitalIdExtractedDetailsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DigitalIdExtractedDetailsApiAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DigitalIdExtractedDetailsApiAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DigitalIdValidationsApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DigitalIdValidationsApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepIdentityDigitalIdApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepIdentityDigitalIdApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepIdentityPhotoIdApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepIdentityPhotoIdApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepIdentityVouchApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepIdentityVouchApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiExtractedDetailsAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressDigitalIdApiExtractedDetailsAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiExtractedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiExtractedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiExtractedDetailsAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressCreditReferenceAgencyApiExtractedDetailsAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\StepAddressSupportingDocumentApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\StepAddressSupportingDocumentApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AmlMatchApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AmlMatchApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AmlMatchApiPropertiesNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AmlMatchApiPropertiesNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AmlCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AmlCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AmlCheckApiDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AmlCheckApiDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiDetailsSignalsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\OfaCheckApiDetailsSignalsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsValidationsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsValidationsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsValidationsNoKnownFraudsterMatchNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RadarCheckApiDetailsValidationsNoKnownFraudsterMatchNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CertifiedDetailsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CertifiedDetailsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\GetVerificationResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\GetVerificationResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CreateTeamResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CreateTeamResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CreateTeamResponseCredentialsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CreateTeamResponseCredentialsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CreateTeamInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CreateTeamInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\TeamNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\TeamNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PublicAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PublicAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CheckResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CheckResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RecordCreditBureauVerificationChecksCheckResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RecordCreditBureauVerificationChecksCheckResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CreditBureauVerificationReportNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CreditBureauVerificationReportNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\OnlineFootprintChecksAnyOfNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\OnlineFootprintChecksAnyOfNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\OnlineFootprintVerificationReportNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\OnlineFootprintVerificationReportNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AmlVerificationReportNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AmlVerificationReportNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\RecordStringUnknownNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\RecordStringUnknownNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SmartLookupMetadataApiNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SmartLookupMetadataApiNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SmartLookupMetadataApiThresholdsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SmartLookupMetadataApiThresholdsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\GetSmartLookupResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\GetSmartLookupResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\GetSmartLookupResponseAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\GetSmartLookupResponseAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AddressInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AddressInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SmartLookupInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SmartLookupInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\SmartLookupInputThresholdsNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\SmartLookupInputThresholdsNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PostcodeFormattedAddressNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PostcodeFormattedAddressNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\PostcodeResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\PostcodeResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FlowNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FlowNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\CoverageItemNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\CoverageItemNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AuthenticateResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AuthenticateResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AuthenticateInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AuthenticateInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\GetArtefactsResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\GetArtefactsResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AlertAccountResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AlertAccountResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ListAlertAccountsResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ListAlertAccountsResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\DatasetReferenceNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\DatasetReferenceNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AlertMatchResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AlertMatchResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AMLAlertResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AMLAlertResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\FraudBlocklistAlertResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\FraudBlocklistAlertResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AlertAccountDetailResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AlertAccountDetailResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ToggleAlertsResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ToggleAlertsResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\ToggleAlertsInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\ToggleAlertsInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AcknowledgeAlertResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AcknowledgeAlertResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AdverseMediaArticleNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AdverseMediaArticleNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AdverseMediaResponseNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AdverseMediaResponseNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\AdverseMediaInputNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\AdverseMediaInputNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifySupportingDocumentsPostBodyNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifySupportingDocumentsPostBodyNormalizer(),
            \Vouchsafe\OpenAPI\Normalizer\VerifyPhotoIdPostBodyNormalizer::class => new \Vouchsafe\OpenAPI\Normalizer\VerifyPhotoIdPostBodyNormalizer(),
            \Vouchsafe\OpenAPI\Runtime\Normalizer\ReferenceNormalizer::class => new \Vouchsafe\OpenAPI\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}