<?php

namespace ShipStream\Ups\Api\Normalizer;

use ShipStream\Ups\Api\Runtime\Normalizer\CheckArray;
use ShipStream\Ups\Api\Runtime\Normalizer\ValidatorTrait;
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
        
        \ShipStream\Ups\Api\Model\XAVRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\XAVRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\XAVResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVRequest::class => \ShipStream\Ups\Api\Normalizer\XAVRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVRequestRequest::class => \ShipStream\Ups\Api\Normalizer\XAVRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RequestTransactionReference::class => \ShipStream\Ups\Api\Normalizer\RequestTransactionReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat::class => \ShipStream\Ups\Api\Normalizer\XAVRequestAddressKeyFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVResponse::class => \ShipStream\Ups\Api\Normalizer\XAVResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVResponseResponse::class => \ShipStream\Ups\Api\Normalizer\XAVResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ResponseResponseStatus::class => \ShipStream\Ups\Api\Normalizer\ResponseResponseStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ResponseAlert::class => \ShipStream\Ups\Api\Normalizer\ResponseAlertNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ResponseTransactionReference::class => \ShipStream\Ups\Api\Normalizer\ResponseTransactionReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVResponseAddressClassification::class => \ShipStream\Ups\Api\Normalizer\XAVResponseAddressClassificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\XAVResponseCandidate::class => \ShipStream\Ups\Api\Normalizer\XAVResponseCandidateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CandidateAddressClassification::class => \ShipStream\Ups\Api\Normalizer\CandidateAddressClassificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CandidateAddressKeyFormat::class => \ShipStream\Ups\Api\Normalizer\CandidateAddressKeyFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ErrorResponse::class => \ShipStream\Ups\Api\Normalizer\ErrorResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ErrorResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\ErrorResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Error::class => \ShipStream\Ups\Api\Normalizer\ErrorNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DANGEROUSGOODSUTILITYRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DANGEROUSGOODSUTILITYResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalReferenceDataRequest::class => \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalReferenceDataRequestRequest::class => \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalReferenceDataResponse::class => \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseResponse::class => \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseChemicalData::class => \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseChemicalDataNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalDataChemicalDetail::class => \ShipStream\Ups\Api\Normalizer\ChemicalDataChemicalDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalDataProperShippingNameDetail::class => \ShipStream\Ups\Api\Normalizer\ChemicalDataProperShippingNameDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChemicalDataPackageQuantityLimitDetail::class => \ShipStream\Ups\Api\Normalizer\ChemicalDataPackageQuantityLimitDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DANGEROUSGOODSUTILITYAPCRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYAPCRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DANGEROUSGOODSUTILITYAPCResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYAPCResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckRequest::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckRequestRequest::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckRequestShipment::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckShipmentShipFromAddress::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentShipFromAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckShipmentShipToAddress::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentService::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckShipmentPackage::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentPackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackagePackageWeight::class => \ShipStream\Ups\Api\Normalizer\PackagePackageWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\PackageWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageChemicalRecord::class => \ShipStream\Ups\Api\Normalizer\PackageChemicalRecordNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponse::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponseResponse::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ResponseAlertDetail::class => \ShipStream\Ups\Api\Normalizer\ResponseAlertDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlertDetailElementLevelInformation::class => \ShipStream\Ups\Api\Normalizer\AlertDetailElementLevelInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ElementLevelInformationElementIdentifier::class => \ShipStream\Ups\Api\Normalizer\ElementLevelInformationElementIdentifierNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponseService::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponsePackageResults::class => \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponsePackageResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsChemicalRecordResults::class => \ShipStream\Ups\Api\Normalizer\PackageResultsChemicalRecordResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LandedCostRequest::class => \ShipStream\Ups\Api\Normalizer\LandedCostRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LandedCostRequestShipment::class => \ShipStream\Ups\Api\Normalizer\LandedCostRequestShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RequestShipmentItems::class => \ShipStream\Ups\Api\Normalizer\RequestShipmentItemsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LandedCostResponse::class => \ShipStream\Ups\Api\Normalizer\LandedCostResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LandedCostResponseShipment::class => \ShipStream\Ups\Api\Normalizer\LandedCostResponseShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LandedCostResponseShipmentPerfStats::class => \ShipStream\Ups\Api\Normalizer\LandedCostResponseShipmentPerfStatsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BrokerageFeeItems::class => \ShipStream\Ups\Api\Normalizer\BrokerageFeeItemsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ResponseShipmentItems::class => \ShipStream\Ups\Api\Normalizer\ResponseShipmentItemsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Errors::class => \ShipStream\Ups\Api\Normalizer\ErrorsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LOCATORRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\LOCATORRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LOCATORResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\LOCATORResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequest::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestRequest::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestOriginAddress::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestOriginAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginAddressGeocode::class => \ShipStream\Ups\Api\Normalizer\OriginAddressGeocodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginAddressAddressKeyFormat::class => \ShipStream\Ups\Api\Normalizer\OriginAddressAddressKeyFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestTranslate::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestTranslateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestLocationSearchCriteria::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestLocationSearchCriteriaNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationSearchCriteriaSearchOption::class => \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaSearchOptionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SearchOptionOptionType::class => \ShipStream\Ups\Api\Normalizer\SearchOptionOptionTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SearchOptionOptionCode::class => \ShipStream\Ups\Api\Normalizer\SearchOptionOptionCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SearchOptionRelation::class => \ShipStream\Ups\Api\Normalizer\SearchOptionRelationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationSearchCriteriaServiceSearch::class => \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaServiceSearchNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceSearchServiceCode::class => \ShipStream\Ups\Api\Normalizer\ServiceSearchServiceCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceSearchServiceOptionCode::class => \ShipStream\Ups\Api\Normalizer\ServiceSearchServiceOptionCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationSearchCriteriaFreightWillCallSearch::class => \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaFreightWillCallSearchNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightWillCallSearchFacilityAddress::class => \ShipStream\Ups\Api\Normalizer\FreightWillCallSearchFacilityAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationSearchCriteriaAccessPointSearch::class => \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaAccessPointSearchNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointSearchIncludeCriteria::class => \ShipStream\Ups\Api\Normalizer\AccessPointSearchIncludeCriteriaNormalizer::class,
        
        \ShipStream\Ups\Api\Model\IncludeCriteriaMerchantAccountNumberList::class => \ShipStream\Ups\Api\Normalizer\IncludeCriteriaMerchantAccountNumberListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\IncludeCriteriaSearchFilter::class => \ShipStream\Ups\Api\Normalizer\IncludeCriteriaSearchFilterNormalizer::class,
        
        \ShipStream\Ups\Api\Model\IncludeCriteriaServiceOfferingList::class => \ShipStream\Ups\Api\Normalizer\IncludeCriteriaServiceOfferingListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceOfferingListServiceOffering::class => \ShipStream\Ups\Api\Normalizer\ServiceOfferingListServiceOfferingNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointSearchExcludeFromResult::class => \ShipStream\Ups\Api\Normalizer\AccessPointSearchExcludeFromResultNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExcludeFromResultPostalCodeList::class => \ShipStream\Ups\Api\Normalizer\ExcludeFromResultPostalCodeListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PostalCodeListPostalCode::class => \ShipStream\Ups\Api\Normalizer\PostalCodeListPostalCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationSearchCriteriaOpenTimeCriteria::class => \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaOpenTimeCriteriaNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestSortCriteria::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestSortCriteriaNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorRequestServiceGeoUnit::class => \ShipStream\Ups\Api\Normalizer\LocatorRequestServiceGeoUnitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorResponse::class => \ShipStream\Ups\Api\Normalizer\LocatorResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorResponseResponse::class => \ShipStream\Ups\Api\Normalizer\LocatorResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ResponseError::class => \ShipStream\Ups\Api\Normalizer\ResponseErrorNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ErrorErrorLocation::class => \ShipStream\Ups\Api\Normalizer\ErrorErrorLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorResponseGeocode::class => \ShipStream\Ups\Api\Normalizer\LocatorResponseGeocodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocatorResponseSearchResults::class => \ShipStream\Ups\Api\Normalizer\LocatorResponseSearchResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SearchResultsGeocodeCandidate::class => \ShipStream\Ups\Api\Normalizer\SearchResultsGeocodeCandidateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GeocodeCandidateAddressKeyFormat::class => \ShipStream\Ups\Api\Normalizer\GeocodeCandidateAddressKeyFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GeocodeCandidateGeocode::class => \ShipStream\Ups\Api\Normalizer\GeocodeCandidateGeocodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SearchResultsDropLocation::class => \ShipStream\Ups\Api\Normalizer\SearchResultsDropLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationIVR::class => \ShipStream\Ups\Api\Normalizer\DropLocationIVRNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationGeocode::class => \ShipStream\Ups\Api\Normalizer\DropLocationGeocodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationAddressKeyFormat::class => \ShipStream\Ups\Api\Normalizer\DropLocationAddressKeyFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationLocationAttribute::class => \ShipStream\Ups\Api\Normalizer\DropLocationLocationAttributeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationAttributeOptionType::class => \ShipStream\Ups\Api\Normalizer\LocationAttributeOptionTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LocationAttributeOptionCode::class => \ShipStream\Ups\Api\Normalizer\LocationAttributeOptionCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OptionCodeTransportationPickUpSchedule::class => \ShipStream\Ups\Api\Normalizer\OptionCodeTransportationPickUpScheduleNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TransportationPickUpSchedulePickUp::class => \ShipStream\Ups\Api\Normalizer\TransportationPickUpSchedulePickUpNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickUpPickUpDetails::class => \ShipStream\Ups\Api\Normalizer\PickUpPickUpDetailsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationDistance::class => \ShipStream\Ups\Api\Normalizer\DropLocationDistanceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DistanceUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\DistanceUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationSpecialInstructions::class => \ShipStream\Ups\Api\Normalizer\DropLocationSpecialInstructionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationAdditionalComments::class => \ShipStream\Ups\Api\Normalizer\DropLocationAdditionalCommentsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AdditionalCommentsCommentType::class => \ShipStream\Ups\Api\Normalizer\AdditionalCommentsCommentTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationOperatingHours::class => \ShipStream\Ups\Api\Normalizer\DropLocationOperatingHoursNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OperatingHoursStandardHours::class => \ShipStream\Ups\Api\Normalizer\OperatingHoursStandardHoursNormalizer::class,
        
        \ShipStream\Ups\Api\Model\StandardHoursDayOfWeek::class => \ShipStream\Ups\Api\Normalizer\StandardHoursDayOfWeekNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationLocalizedInstruction::class => \ShipStream\Ups\Api\Normalizer\DropLocationLocalizedInstructionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationPromotionInformation::class => \ShipStream\Ups\Api\Normalizer\DropLocationPromotionInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationSortCode::class => \ShipStream\Ups\Api\Normalizer\DropLocationSortCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationServiceOfferingList::class => \ShipStream\Ups\Api\Normalizer\DropLocationServiceOfferingListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationAccessPointInformation::class => \ShipStream\Ups\Api\Normalizer\DropLocationAccessPointInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointInformationBusinessClassificationList::class => \ShipStream\Ups\Api\Normalizer\AccessPointInformationBusinessClassificationListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BusinessClassificationListBusinessClassification::class => \ShipStream\Ups\Api\Normalizer\BusinessClassificationListBusinessClassificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointInformationAccessPointStatus::class => \ShipStream\Ups\Api\Normalizer\AccessPointInformationAccessPointStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointInformationPrivateNetworkList::class => \ShipStream\Ups\Api\Normalizer\AccessPointInformationPrivateNetworkListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PrivateNetworkListPrivateNetwork::class => \ShipStream\Ups\Api\Normalizer\PrivateNetworkListPrivateNetworkNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointInformationAvailability::class => \ShipStream\Ups\Api\Normalizer\AccessPointInformationAvailabilityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailabilityShippingAvailability::class => \ShipStream\Ups\Api\Normalizer\AvailabilityShippingAvailabilityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShippingAvailabilityUnavailableReason::class => \ShipStream\Ups\Api\Normalizer\ShippingAvailabilityUnavailableReasonNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailabilityDCRAvailability::class => \ShipStream\Ups\Api\Normalizer\AvailabilityDCRAvailabilityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DCRAvailabilityUnavailableReason::class => \ShipStream\Ups\Api\Normalizer\DCRAvailabilityUnavailableReasonNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropLocationLocationImage::class => \ShipStream\Ups\Api\Normalizer\DropLocationLocationImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SearchResultsAvailableLocationAttributes::class => \ShipStream\Ups\Api\Normalizer\SearchResultsAvailableLocationAttributesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailableLocationAttributesOptionType::class => \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailableLocationAttributesOptionCode::class => \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailableLocationAttributesOptionCodeTransportationPickUpSchedule::class => \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionCodeTransportationPickUpScheduleNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailableLocationAttributesTransportationPickUpSchedulePickUp::class => \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesTransportationPickUpSchedulePickUpNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AvailableLocationAttributesPickUpPickUpDetails::class => \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesPickUpPickUpDetailsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenerateTokenSuccessResponse::class => \ShipStream\Ups\Api\Normalizer\GenerateTokenSuccessResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RefreshTokenSuccessResponse::class => \ShipStream\Ups\Api\Normalizer\RefreshTokenSuccessResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTDeleteRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTDeleteRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTDeleteResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTDeleteResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeleteRequest::class => \ShipStream\Ups\Api\Normalizer\DeleteRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeleteRequestRequest::class => \ShipStream\Ups\Api\Normalizer\DeleteRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeleteResponse::class => \ShipStream\Ups\Api\Normalizer\DeleteResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeleteResponseResponse::class => \ShipStream\Ups\Api\Normalizer\DeleteResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PushToImageRepositoryRequest::class => \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PushToImageRepositoryRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PushToImageRepositoryRequestFormsHistoryDocumentID::class => \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestFormsHistoryDocumentIDNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PushToImageRepositoryResponse::class => \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PushToImageRepositoryResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTUploadRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTUploadRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTUploadResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTUploadResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UploadRequest::class => \ShipStream\Ups\Api\Normalizer\UploadRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UploadRequestRequest::class => \ShipStream\Ups\Api\Normalizer\UploadRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UploadRequestUserCreatedForm::class => \ShipStream\Ups\Api\Normalizer\UploadRequestUserCreatedFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UploadResponse::class => \ShipStream\Ups\Api\Normalizer\UploadResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UploadResponseResponse::class => \ShipStream\Ups\Api\Normalizer\UploadResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UploadResponseFormsHistoryDocumentID::class => \ShipStream\Ups\Api\Normalizer\UploadResponseFormsHistoryDocumentIDNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateRequest::class => \ShipStream\Ups\Api\Normalizer\PickupRateRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PickupRateRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateRequestShipperAccount::class => \ShipStream\Ups\Api\Normalizer\PickupRateRequestShipperAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateRequestPickupAddress::class => \ShipStream\Ups\Api\Normalizer\PickupRateRequestPickupAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateRequestPickupDateInfo::class => \ShipStream\Ups\Api\Normalizer\PickupRateRequestPickupDateInfoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateResponse::class => \ShipStream\Ups\Api\Normalizer\PickupRateResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PickupRateResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateResponseRateResult::class => \ShipStream\Ups\Api\Normalizer\PickupRateResponseRateResultNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateResultChargeDetail::class => \ShipStream\Ups\Api\Normalizer\RateResultChargeDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateResultTaxCharges::class => \ShipStream\Ups\Api\Normalizer\RateResultTaxChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRateResponseWeekendServiceTerritory::class => \ShipStream\Ups\Api\Normalizer\PickupRateResponseWeekendServiceTerritoryNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPCancelRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPCancelRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPCancelResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPCancelResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCancelRequest::class => \ShipStream\Ups\Api\Normalizer\PickupCancelRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCancelRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PickupCancelRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCancelResponse::class => \ShipStream\Ups\Api\Normalizer\PickupCancelResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCancelResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PickupCancelResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCancelResponseGWNStatus::class => \ShipStream\Ups\Api\Normalizer\PickupCancelResponseGWNStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPCreationRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPCreationRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPCreationResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPCreationResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequest::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestShipper::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestShipperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipperAccount::class => \ShipStream\Ups\Api\Normalizer\ShipperAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipperChargeCard::class => \ShipStream\Ups\Api\Normalizer\ShipperChargeCardNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ChargeCardCardAddress::class => \ShipStream\Ups\Api\Normalizer\ChargeCardCardAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestPickupDateInfo::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupDateInfoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestPickupAddress::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupAddressPhone::class => \ShipStream\Ups\Api\Normalizer\PickupAddressPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestPickupPiece::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupPieceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestTotalWeight::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTotalWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestTrackingData::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTrackingDataNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestTrackingDataWithReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTrackingDataWithReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationRequestFreightOptions::class => \ShipStream\Ups\Api\Normalizer\PickupCreationRequestFreightOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightOptionsShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\FreightOptionsShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightOptionsDestinationAddress::class => \ShipStream\Ups\Api\Normalizer\FreightOptionsDestinationAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightOptionsShipmentDetail::class => \ShipStream\Ups\Api\Normalizer\FreightOptionsShipmentDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentDetailPalletInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentDetailPalletInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PalletInformationDimensions::class => \ShipStream\Ups\Api\Normalizer\PalletInformationDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DimensionsUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\DimensionsUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationResponse::class => \ShipStream\Ups\Api\Normalizer\PickupCreationResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PickupCreationResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationResponseWeekendServiceTerritory::class => \ShipStream\Ups\Api\Normalizer\PickupCreationResponseWeekendServiceTerritoryNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationResponseRateStatus::class => \ShipStream\Ups\Api\Normalizer\PickupCreationResponseRateStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupCreationResponseRateResult::class => \ShipStream\Ups\Api\Normalizer\PickupCreationResponseRateResultNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateResultDisclaimer::class => \ShipStream\Ups\Api\Normalizer\RateResultDisclaimerNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPPolDivRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPPolDivRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPPolDivResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPPolDivResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetPoliticalDivision1ListRequest::class => \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetPoliticalDivision1ListRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetPoliticalDivision1ListResponse::class => \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetPoliticalDivision1ListResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPServCenterRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPServCenterRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPServCenterResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPServCenterResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequest::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestPickupPiece::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestPickupPieceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestOriginAddress::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestOriginAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginAddressOriginSearchCriteria::class => \ShipStream\Ups\Api\Normalizer\OriginAddressOriginSearchCriteriaNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestDestinationAddress::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestDestinationAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesResponse::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesResponseServiceCenterLocation::class => \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseServiceCenterLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceCenterLocationDropOffFacilities::class => \ShipStream\Ups\Api\Normalizer\ServiceCenterLocationDropOffFacilitiesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropOffFacilitiesAddress::class => \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropOffFacilitiesFacilityTime::class => \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesFacilityTimeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FacilityTimeDayOfWeek::class => \ShipStream\Ups\Api\Normalizer\FacilityTimeDayOfWeekNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropOffFacilitiesLocalizedInstruction::class => \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesLocalizedInstructionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DropOffFacilitiesDistance::class => \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesDistanceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceCenterLocationPickupFacilities::class => \ShipStream\Ups\Api\Normalizer\ServiceCenterLocationPickupFacilitiesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupFacilitiesAddress::class => \ShipStream\Ups\Api\Normalizer\PickupFacilitiesAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupFacilitiesFacilityTime::class => \ShipStream\Ups\Api\Normalizer\PickupFacilitiesFacilityTimeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupFacilitiesFacilityTimeDayOfWeek::class => \ShipStream\Ups\Api\Normalizer\PickupFacilitiesFacilityTimeDayOfWeekNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPPendingRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPPendingRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PICKUPPendingResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PICKUPPendingResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupPendingStatusRequest::class => \ShipStream\Ups\Api\Normalizer\PickupPendingStatusRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupPendingStatusRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PickupPendingStatusRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupPendingStatusResponse::class => \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupPendingStatusResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupPendingStatusResponsePendingStatus::class => \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponsePendingStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PRENOTIFICATIONRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\PRENOTIFICATIONRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PRENOTIFICATIONResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\PRENOTIFICATIONResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationRequest::class => \ShipStream\Ups\Api\Normalizer\PreNotificationRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationRequestRequest::class => \ShipStream\Ups\Api\Normalizer\PreNotificationRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationRequestShipment::class => \ShipStream\Ups\Api\Normalizer\PreNotificationRequestShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationShipmentShipToAddress::class => \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationShipmentShipFromAddress::class => \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentShipFromAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationShipmentPackage::class => \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentPackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationPackageChemicalRecord::class => \ShipStream\Ups\Api\Normalizer\PreNotificationPackageChemicalRecordNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationResponse::class => \ShipStream\Ups\Api\Normalizer\PreNotificationResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreNotificationResponseResponse::class => \ShipStream\Ups\Api\Normalizer\PreNotificationResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QUANTUMVIEWRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\QUANTUMVIEWRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QUANTUMVIEWResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\QUANTUMVIEWResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewRequest::class => \ShipStream\Ups\Api\Normalizer\QuantumViewRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewRequestRequest::class => \ShipStream\Ups\Api\Normalizer\QuantumViewRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewRequestSubscriptionRequest::class => \ShipStream\Ups\Api\Normalizer\QuantumViewRequestSubscriptionRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionRequestDateTimeRange::class => \ShipStream\Ups\Api\Normalizer\SubscriptionRequestDateTimeRangeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewResponse::class => \ShipStream\Ups\Api\Normalizer\QuantumViewResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewResponseResponse::class => \ShipStream\Ups\Api\Normalizer\QuantumViewResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewResponseQuantumViewEvents::class => \ShipStream\Ups\Api\Normalizer\QuantumViewResponseQuantumViewEventsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\QuantumViewEventsSubscriptionEvents::class => \ShipStream\Ups\Api\Normalizer\QuantumViewEventsSubscriptionEventsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionStatus::class => \ShipStream\Ups\Api\Normalizer\SubscriptionEventsSubscriptionStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionEventsDateRange::class => \ShipStream\Ups\Api\Normalizer\SubscriptionEventsDateRangeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile::class => \ShipStream\Ups\Api\Normalizer\SubscriptionEventsSubscriptionFileNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionFileStatusType::class => \ShipStream\Ups\Api\Normalizer\SubscriptionFileStatusTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionFileManifest::class => \ShipStream\Ups\Api\Normalizer\SubscriptionFileManifestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestShipper::class => \ShipStream\Ups\Api\Normalizer\ManifestShipperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestShipperAddress::class => \ShipStream\Ups\Api\Normalizer\ManifestShipperAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestShipTo::class => \ShipStream\Ups\Api\Normalizer\ManifestShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestShipToAddress::class => \ShipStream\Ups\Api\Normalizer\ManifestShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ManifestReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestService::class => \ShipStream\Ups\Api\Normalizer\ManifestServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestPackage::class => \ShipStream\Ups\Api\Normalizer\ManifestPackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageActivity::class => \ShipStream\Ups\Api\Normalizer\PackageActivityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestPackageDimensions::class => \ShipStream\Ups\Api\Normalizer\ManifestPackageDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageDimensionalWeight::class => \ShipStream\Ups\Api\Normalizer\PackageDimensionalWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DimensionalWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\DimensionalWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestPackagePackageWeight::class => \ShipStream\Ups\Api\Normalizer\ManifestPackagePackageWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestPackageReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ManifestPackageReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestPackagePackageServiceOptions::class => \ShipStream\Ups\Api\Normalizer\ManifestPackagePackageServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestPackageServiceOptionsCOD::class => \ShipStream\Ups\Api\Normalizer\ManifestPackageServiceOptionsCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODCODAmount::class => \ShipStream\Ups\Api\Normalizer\CODCODAmountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsInsuredValue::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsInsuredValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\ManifestShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsCallTagARS::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCallTagARSNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestCustomsValue::class => \ShipStream\Ups\Api\Normalizer\ManifestCustomsValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestBillToAccount::class => \ShipStream\Ups\Api\Normalizer\ManifestBillToAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ManifestUAPAddress::class => \ShipStream\Ups\Api\Normalizer\ManifestUAPAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UAPAddressAddress::class => \ShipStream\Ups\Api\Normalizer\UAPAddressAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionFileOrigin::class => \ShipStream\Ups\Api\Normalizer\SubscriptionFileOriginNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginPackageReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\OriginPackageReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginShipmentReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\OriginShipmentReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginActivityLocation::class => \ShipStream\Ups\Api\Normalizer\OriginActivityLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ActivityLocationAddressArtifactFormat::class => \ShipStream\Ups\Api\Normalizer\ActivityLocationAddressArtifactFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OriginBillToAccount::class => \ShipStream\Ups\Api\Normalizer\OriginBillToAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionFileException::class => \ShipStream\Ups\Api\Normalizer\SubscriptionFileExceptionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExceptionPackageReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ExceptionPackageReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExceptionShipmentReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ExceptionShipmentReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExceptionUpdatedAddress::class => \ShipStream\Ups\Api\Normalizer\ExceptionUpdatedAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UpdatedAddressAddressExtendedInformation::class => \ShipStream\Ups\Api\Normalizer\UpdatedAddressAddressExtendedInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExceptionResolution::class => \ShipStream\Ups\Api\Normalizer\ExceptionResolutionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExceptionActivityLocation::class => \ShipStream\Ups\Api\Normalizer\ExceptionActivityLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExceptionBillToAccount::class => \ShipStream\Ups\Api\Normalizer\ExceptionBillToAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionFileDelivery::class => \ShipStream\Ups\Api\Normalizer\SubscriptionFileDeliveryNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryPackageReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\DeliveryPackageReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryShipmentReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\DeliveryShipmentReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryActivityLocation::class => \ShipStream\Ups\Api\Normalizer\DeliveryActivityLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryDeliveryLocation::class => \ShipStream\Ups\Api\Normalizer\DeliveryDeliveryLocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryLocationAddressArtifactFormat::class => \ShipStream\Ups\Api\Normalizer\DeliveryLocationAddressArtifactFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AddressArtifactFormatAddressExtendedInformation::class => \ShipStream\Ups\Api\Normalizer\AddressArtifactFormatAddressExtendedInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryCOD::class => \ShipStream\Ups\Api\Normalizer\DeliveryCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryBillToAccount::class => \ShipStream\Ups\Api\Normalizer\DeliveryBillToAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubscriptionFileGeneric::class => \ShipStream\Ups\Api\Normalizer\SubscriptionFileGenericNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericShipmentReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\GenericShipmentReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericPackageReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\GenericPackageReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericService::class => \ShipStream\Ups\Api\Normalizer\GenericServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericActivity::class => \ShipStream\Ups\Api\Normalizer\GenericActivityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericBillToAccount::class => \ShipStream\Ups\Api\Normalizer\GenericBillToAccountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericShipTo::class => \ShipStream\Ups\Api\Normalizer\GenericShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GenericFailureNotification::class => \ShipStream\Ups\Api\Normalizer\GenericFailureNotificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FailureNotificationFailureNotificationCode::class => \ShipStream\Ups\Api\Normalizer\FailureNotificationFailureNotificationCodeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RATERequestWrapper::class => \ShipStream\Ups\Api\Normalizer\RATERequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RATEResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\RATEResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateRequest::class => \ShipStream\Ups\Api\Normalizer\RateRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateRequestRequest::class => \ShipStream\Ups\Api\Normalizer\RateRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateRequestPickupType::class => \ShipStream\Ups\Api\Normalizer\RateRequestPickupTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateRequestCustomerClassification::class => \ShipStream\Ups\Api\Normalizer\RateRequestCustomerClassificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateRequestShipment::class => \ShipStream\Ups\Api\Normalizer\RateRequestShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentShipper::class => \ShipStream\Ups\Api\Normalizer\RateShipmentShipperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipperAddress::class => \ShipStream\Ups\Api\Normalizer\ShipperAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentShipTo::class => \ShipStream\Ups\Api\Normalizer\RateShipmentShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipToAddress::class => \ShipStream\Ups\Api\Normalizer\ShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentShipFrom::class => \ShipStream\Ups\Api\Normalizer\RateShipmentShipFromNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipFromAddress::class => \ShipStream\Ups\Api\Normalizer\ShipFromAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentAlternateDeliveryAddress::class => \ShipStream\Ups\Api\Normalizer\RateShipmentAlternateDeliveryAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateAlternateDeliveryAddressAddress::class => \ShipStream\Ups\Api\Normalizer\RateAlternateDeliveryAddressAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipmentIndicationType::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipmentIndicationTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentPaymentDetails::class => \ShipStream\Ups\Api\Normalizer\ShipmentPaymentDetailsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PaymentDetailsShipmentCharge::class => \ShipStream\Ups\Api\Normalizer\PaymentDetailsShipmentChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentChargeBillShipper::class => \ShipStream\Ups\Api\Normalizer\RateShipmentChargeBillShipperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargeBillReceiver::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillReceiverNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BillReceiverAddress::class => \ShipStream\Ups\Api\Normalizer\BillReceiverAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentChargeBillThirdParty::class => \ShipStream\Ups\Api\Normalizer\RateShipmentChargeBillThirdPartyNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateBillThirdPartyAddress::class => \ShipStream\Ups\Api\Normalizer\RateBillThirdPartyAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentFRSPaymentInformation::class => \ShipStream\Ups\Api\Normalizer\RateShipmentFRSPaymentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FRSPaymentInformationType::class => \ShipStream\Ups\Api\Normalizer\FRSPaymentInformationTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FRSPaymentInformationAddress::class => \ShipStream\Ups\Api\Normalizer\FRSPaymentInformationAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentFreightShipmentInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentFreightShipmentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipmentInformationFreightDensityInfo::class => \ShipStream\Ups\Api\Normalizer\FreightShipmentInformationFreightDensityInfoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightDensityInfoAdjustedHeight::class => \ShipStream\Ups\Api\Normalizer\FreightDensityInfoAdjustedHeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AdjustedHeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\AdjustedHeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightDensityInfoHandlingUnits::class => \ShipStream\Ups\Api\Normalizer\FreightDensityInfoHandlingUnitsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitsType::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitsTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitsDimensions::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitsDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitsUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitsUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipmentTotalWeight::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipmentTotalWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentTotalWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\ShipmentTotalWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentPackage::class => \ShipStream\Ups\Api\Normalizer\RateShipmentPackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackagePackagingType::class => \ShipStream\Ups\Api\Normalizer\PackagePackagingTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageDimensions::class => \ShipStream\Ups\Api\Normalizer\PackageDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageDimWeight::class => \ShipStream\Ups\Api\Normalizer\PackageDimWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DimWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\DimWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageCommodity::class => \ShipStream\Ups\Api\Normalizer\PackageCommodityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityNMFC::class => \ShipStream\Ups\Api\Normalizer\CommodityNMFCNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatePackagePackageServiceOptions::class => \ShipStream\Ups\Api\Normalizer\RatePackagePackageServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatePackageServiceOptionsDeliveryConfirmation::class => \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDeliveryConfirmationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsAccessPointCOD::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsAccessPointCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsCOD::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatePackageServiceOptionsDeclaredValue::class => \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDeclaredValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsShipperDeclaredValue::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsShipperDeclaredValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsInsurance::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsInsuranceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InsuranceBasicFlexibleParcelIndicator::class => \ShipStream\Ups\Api\Normalizer\InsuranceBasicFlexibleParcelIndicatorNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InsuranceExtendedFlexibleParcelIndicator::class => \ShipStream\Ups\Api\Normalizer\InsuranceExtendedFlexibleParcelIndicatorNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InsuranceTimeInTransitFlexibleParcelIndicator::class => \ShipStream\Ups\Api\Normalizer\InsuranceTimeInTransitFlexibleParcelIndicatorNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatePackageServiceOptionsHazMat::class => \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsHazMatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HazMatHazMatChemicalRecord::class => \ShipStream\Ups\Api\Normalizer\HazMatHazMatChemicalRecordNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatePackageServiceOptionsDryIce::class => \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDryIceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DryIceDryIceWeight::class => \ShipStream\Ups\Api\Normalizer\DryIceDryIceWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DryIceWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\DryIceWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageSimpleRate::class => \ShipStream\Ups\Api\Normalizer\PackageSimpleRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatePackageUPSPremier::class => \ShipStream\Ups\Api\Normalizer\RatePackageUPSPremierNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\RateShipmentShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsAccessPointCOD::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsAccessPointCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsCOD::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsCODCODAmount::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCODCODAmountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsDeliveryConfirmation::class => \ShipStream\Ups\Api\Normalizer\RateShipmentServiceOptionsDeliveryConfirmationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsPickupOptions::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsPickupOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDeliveryOptions::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeliveryOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsRestrictedArticles::class => \ShipStream\Ups\Api\Normalizer\RateShipmentServiceOptionsRestrictedArticlesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsImportControl::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsImportControlNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsReturnService::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsReturnServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipmentRatingOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentInvoiceLineTotal::class => \ShipStream\Ups\Api\Normalizer\ShipmentInvoiceLineTotalNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentPromotionalDiscountInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentPromotionalDiscountInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentDeliveryTimeInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentDeliveryTimeInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryTimeInformationPickup::class => \ShipStream\Ups\Api\Normalizer\DeliveryTimeInformationPickupNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryTimeInformationReturnContractServices::class => \ShipStream\Ups\Api\Normalizer\DeliveryTimeInformationReturnContractServicesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateResponse::class => \ShipStream\Ups\Api\Normalizer\RateResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateResponseResponse::class => \ShipStream\Ups\Api\Normalizer\RateResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateResponseRatedShipment::class => \ShipStream\Ups\Api\Normalizer\RateResponseRatedShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentDisclaimer::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentDisclaimerNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentService::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentRatedShipmentAlert::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentRatedShipmentAlertNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentBillingWeight::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentBillingWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BillingWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\BillingWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentTransportationCharges::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentTransportationChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentBaseServiceCharge::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentBaseServiceChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentItemizedCharges::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentItemizedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentFRSShipmentData::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentFRSShipmentDataNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FRSShipmentDataTransportationCharges::class => \ShipStream\Ups\Api\Normalizer\FRSShipmentDataTransportationChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TransportationChargesGrossCharge::class => \ShipStream\Ups\Api\Normalizer\TransportationChargesGrossChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TransportationChargesDiscountAmount::class => \ShipStream\Ups\Api\Normalizer\TransportationChargesDiscountAmountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TransportationChargesNetCharge::class => \ShipStream\Ups\Api\Normalizer\TransportationChargesNetChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FRSShipmentDataFreightDensityRate::class => \ShipStream\Ups\Api\Normalizer\FRSShipmentDataFreightDensityRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FRSShipmentDataHandlingUnits::class => \ShipStream\Ups\Api\Normalizer\FRSShipmentDataHandlingUnitsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitsAdjustedHeight::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitsAdjustedHeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageBaseServiceCharge::class => \ShipStream\Ups\Api\Normalizer\RatedPackageBaseServiceChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentServiceOptionsCharges::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentServiceOptionsChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentTaxCharges::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentTaxChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentTotalCharges::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentTotalChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentTotalChargesWithTaxes::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentTotalChargesWithTaxesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentNegotiatedRateCharges::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentNegotiatedRateChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NegotiatedRateChargesItemizedCharges::class => \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesItemizedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NegotiatedRateChargesTaxCharges::class => \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTaxChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NegotiatedRateChargesTotalCharge::class => \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTotalChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NegotiatedRateChargesTotalChargesWithTaxes::class => \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTotalChargesWithTaxesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentRatedPackage::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentRatedPackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageTransportationCharges::class => \ShipStream\Ups\Api\Normalizer\RatedPackageTransportationChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageServiceOptionsCharges::class => \ShipStream\Ups\Api\Normalizer\RatedPackageServiceOptionsChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageTotalCharges::class => \ShipStream\Ups\Api\Normalizer\RatedPackageTotalChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageBillingWeight::class => \ShipStream\Ups\Api\Normalizer\RatedPackageBillingWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageBillingWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\RatedPackageBillingWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageAccessorial::class => \ShipStream\Ups\Api\Normalizer\RatedPackageAccessorialNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageItemizedCharges::class => \ShipStream\Ups\Api\Normalizer\RatedPackageItemizedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageRateModifier::class => \ShipStream\Ups\Api\Normalizer\RatedPackageRateModifierNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageNegotiatedCharges::class => \ShipStream\Ups\Api\Normalizer\RatedPackageNegotiatedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NegotiatedChargesItemizedCharges::class => \ShipStream\Ups\Api\Normalizer\NegotiatedChargesItemizedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedPackageSimpleRate::class => \ShipStream\Ups\Api\Normalizer\RatedPackageSimpleRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RatedShipmentTimeInTransit::class => \ShipStream\Ups\Api\Normalizer\RatedShipmentTimeInTransitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TimeInTransitServiceSummary::class => \ShipStream\Ups\Api\Normalizer\TimeInTransitServiceSummaryNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceSummaryService::class => \ShipStream\Ups\Api\Normalizer\ServiceSummaryServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ServiceSummaryEstimatedArrival::class => \ShipStream\Ups\Api\Normalizer\ServiceSummaryEstimatedArrivalNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EstimatedArrivalArrival::class => \ShipStream\Ups\Api\Normalizer\EstimatedArrivalArrivalNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EstimatedArrivalPickup::class => \ShipStream\Ups\Api\Normalizer\EstimatedArrivalPickupNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SHIPRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\SHIPRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SHIPResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\SHIPResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentRequest::class => \ShipStream\Ups\Api\Normalizer\ShipmentRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentRequestRequest::class => \ShipStream\Ups\Api\Normalizer\ShipmentRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentRequestShipment::class => \ShipStream\Ups\Api\Normalizer\ShipmentRequestShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentReturnService::class => \ShipStream\Ups\Api\Normalizer\ShipmentReturnServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipper::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipperPhone::class => \ShipStream\Ups\Api\Normalizer\ShipperPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipTo::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipToPhone::class => \ShipStream\Ups\Api\Normalizer\ShipToPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentAlternateDeliveryAddress::class => \ShipStream\Ups\Api\Normalizer\ShipmentAlternateDeliveryAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateDeliveryAddressAddress::class => \ShipStream\Ups\Api\Normalizer\AlternateDeliveryAddressAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipFrom::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipFromNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipFromTaxIDType::class => \ShipStream\Ups\Api\Normalizer\ShipFromTaxIDTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipFromPhone::class => \ShipStream\Ups\Api\Normalizer\ShipFromPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipFromVendorInfo::class => \ShipStream\Ups\Api\Normalizer\ShipFromVendorInfoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentPaymentInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentPaymentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PaymentInformationShipmentCharge::class => \ShipStream\Ups\Api\Normalizer\PaymentInformationShipmentChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargeBillShipper::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillShipperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BillShipperCreditCard::class => \ShipStream\Ups\Api\Normalizer\BillShipperCreditCardNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CreditCardAddress::class => \ShipStream\Ups\Api\Normalizer\CreditCardAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargeBillThirdParty::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillThirdPartyNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BillThirdPartyAddress::class => \ShipStream\Ups\Api\Normalizer\BillThirdPartyAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentFRSPaymentInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentFRSPaymentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentDGSignatoryInfo::class => \ShipStream\Ups\Api\Normalizer\ShipmentDGSignatoryInfoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ShipmentReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\ShipmentShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsNotification::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsNotificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NotificationEMail::class => \ShipStream\Ups\Api\Normalizer\NotificationEMailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NotificationVoiceMessage::class => \ShipStream\Ups\Api\Normalizer\NotificationVoiceMessageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NotificationTextMessage::class => \ShipStream\Ups\Api\Normalizer\NotificationTextMessageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\NotificationLocale::class => \ShipStream\Ups\Api\Normalizer\NotificationLocaleNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsLabelDelivery::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsLabelDeliveryNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelDeliveryEMail::class => \ShipStream\Ups\Api\Normalizer\LabelDeliveryEMailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsInternationalForms::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsInternationalFormsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsUserCreatedForm::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsUserCreatedFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsUPSPremiumCareForm::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsUPSPremiumCareFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UPSPremiumCareFormLanguageForUPSPremiumCare::class => \ShipStream\Ups\Api\Normalizer\UPSPremiumCareFormLanguageForUPSPremiumCareNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsCN22Form::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsCN22FormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CN22FormCN22Content::class => \ShipStream\Ups\Api\Normalizer\CN22FormCN22ContentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CN22ContentCN22ContentWeight::class => \ShipStream\Ups\Api\Normalizer\CN22ContentCN22ContentWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CN22ContentWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\CN22ContentWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsEEIFilingOption::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsEEIFilingOptionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EEIFilingOptionUPSFiled::class => \ShipStream\Ups\Api\Normalizer\EEIFilingOptionUPSFiledNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UPSFiledPOA::class => \ShipStream\Ups\Api\Normalizer\UPSFiledPOANormalizer::class,
        
        \ShipStream\Ups\Api\Model\EEIFilingOptionShipperFiled::class => \ShipStream\Ups\Api\Normalizer\EEIFilingOptionShipperFiledNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsContacts::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsContactsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ContactsForwardAgent::class => \ShipStream\Ups\Api\Normalizer\ContactsForwardAgentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ForwardAgentAddress::class => \ShipStream\Ups\Api\Normalizer\ForwardAgentAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ContactsUltimateConsignee::class => \ShipStream\Ups\Api\Normalizer\ContactsUltimateConsigneeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UltimateConsigneeAddress::class => \ShipStream\Ups\Api\Normalizer\UltimateConsigneeAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UltimateConsigneeUltimateConsigneeType::class => \ShipStream\Ups\Api\Normalizer\UltimateConsigneeUltimateConsigneeTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ContactsIntermediateConsignee::class => \ShipStream\Ups\Api\Normalizer\ContactsIntermediateConsigneeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\IntermediateConsigneeAddress::class => \ShipStream\Ups\Api\Normalizer\IntermediateConsigneeAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ContactsProducer::class => \ShipStream\Ups\Api\Normalizer\ContactsProducerNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProducerAddress::class => \ShipStream\Ups\Api\Normalizer\ProducerAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProducerPhone::class => \ShipStream\Ups\Api\Normalizer\ProducerPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ContactsSoldTo::class => \ShipStream\Ups\Api\Normalizer\ContactsSoldToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SoldToPhone::class => \ShipStream\Ups\Api\Normalizer\SoldToPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SoldToAddress::class => \ShipStream\Ups\Api\Normalizer\SoldToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsProduct::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsProductNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductUnit::class => \ShipStream\Ups\Api\Normalizer\ProductUnitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UnitUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\UnitUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductNetCostDateRange::class => \ShipStream\Ups\Api\Normalizer\ProductNetCostDateRangeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductProductWeight::class => \ShipStream\Ups\Api\Normalizer\ProductProductWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\ProductWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductScheduleB::class => \ShipStream\Ups\Api\Normalizer\ProductScheduleBNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ScheduleBUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\ScheduleBUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductExcludeFromForm::class => \ShipStream\Ups\Api\Normalizer\ProductExcludeFromFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductPackingListInfo::class => \ShipStream\Ups\Api\Normalizer\ProductPackingListInfoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackingListInfoPackageAssociated::class => \ShipStream\Ups\Api\Normalizer\PackingListInfoPackageAssociatedNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ProductEEIInformation::class => \ShipStream\Ups\Api\Normalizer\ProductEEIInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EEIInformationLicense::class => \ShipStream\Ups\Api\Normalizer\EEIInformationLicenseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EEIInformationDDTCInformation::class => \ShipStream\Ups\Api\Normalizer\EEIInformationDDTCInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DDTCInformationUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\DDTCInformationUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsDiscount::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsDiscountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsFreightCharges::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsFreightChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsInsuranceCharges::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsInsuranceChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsOtherCharges::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsOtherChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InternationalFormsBlanketPeriod::class => \ShipStream\Ups\Api\Normalizer\InternationalFormsBlanketPeriodNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDeliveryConfirmation::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeliveryConfirmationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsLabelMethod::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsLabelMethodNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsPreAlertNotification::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsPreAlertNotificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreAlertNotificationEMailMessage::class => \ShipStream\Ups\Api\Normalizer\PreAlertNotificationEMailMessageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreAlertNotificationVoiceMessage::class => \ShipStream\Ups\Api\Normalizer\PreAlertNotificationVoiceMessageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreAlertNotificationTextMessage::class => \ShipStream\Ups\Api\Normalizer\PreAlertNotificationTextMessageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PreAlertNotificationLocale::class => \ShipStream\Ups\Api\Normalizer\PreAlertNotificationLocaleNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsRestrictedArticles::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsRestrictedArticlesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentPackage::class => \ShipStream\Ups\Api\Normalizer\ShipmentPackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackagePackaging::class => \ShipStream\Ups\Api\Normalizer\PackagePackagingNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\PackageReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageUPSPremier::class => \ShipStream\Ups\Api\Normalizer\PackageUPSPremierNormalizer::class,
        
        \ShipStream\Ups\Api\Model\UPSPremierHandlingInstructions::class => \ShipStream\Ups\Api\Normalizer\UPSPremierHandlingInstructionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackagePackageServiceOptions::class => \ShipStream\Ups\Api\Normalizer\PackagePackageServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsDeliveryConfirmation::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDeliveryConfirmationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsDeclaredValue::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDeclaredValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeclaredValueType::class => \ShipStream\Ups\Api\Normalizer\DeclaredValueTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsCODCODAmount::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsCODCODAmountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsNotification::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsNotificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsNotificationEMail::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsNotificationEMailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsHazMat::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsHazMatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageServiceOptionsDryIce::class => \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDryIceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageHazMatPackageInformation::class => \ShipStream\Ups\Api\Normalizer\PackageHazMatPackageInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentRequestLabelSpecification::class => \ShipStream\Ups\Api\Normalizer\ShipmentRequestLabelSpecificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelSpecificationLabelImageFormat::class => \ShipStream\Ups\Api\Normalizer\LabelSpecificationLabelImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelSpecificationLabelStockSize::class => \ShipStream\Ups\Api\Normalizer\LabelSpecificationLabelStockSizeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelSpecificationInstruction::class => \ShipStream\Ups\Api\Normalizer\LabelSpecificationInstructionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentRequestReceiptSpecification::class => \ShipStream\Ups\Api\Normalizer\ShipmentRequestReceiptSpecificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ReceiptSpecificationImageFormat::class => \ShipStream\Ups\Api\Normalizer\ReceiptSpecificationImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResponse::class => \ShipStream\Ups\Api\Normalizer\ShipmentResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResponseResponse::class => \ShipStream\Ups\Api\Normalizer\ShipmentResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResponseShipmentResults::class => \ShipStream\Ups\Api\Normalizer\ShipmentResponseShipmentResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsDisclaimer::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsDisclaimerNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsShipmentCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsShipmentChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesBaseServiceCharge::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesBaseServiceChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesTransportationCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesTransportationChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesItemizedCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesItemizedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesServiceOptionsCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesServiceOptionsChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesTaxCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesTaxChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesTotalCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesTotalChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentChargesTotalChargesWithTaxes::class => \ShipStream\Ups\Api\Normalizer\ShipmentChargesTotalChargesWithTaxesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsNegotiatedRateCharges::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsNegotiatedRateChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsFRSShipmentData::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsFRSShipmentDataNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsBillingWeight::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsBillingWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsPackageResults::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsPackageResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsBaseServiceCharge::class => \ShipStream\Ups\Api\Normalizer\PackageResultsBaseServiceChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsServiceOptionsCharges::class => \ShipStream\Ups\Api\Normalizer\PackageResultsServiceOptionsChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsShippingLabel::class => \ShipStream\Ups\Api\Normalizer\PackageResultsShippingLabelNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShippingLabelImageFormat::class => \ShipStream\Ups\Api\Normalizer\ShippingLabelImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsShippingReceipt::class => \ShipStream\Ups\Api\Normalizer\PackageResultsShippingReceiptNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShippingReceiptImageFormat::class => \ShipStream\Ups\Api\Normalizer\ShippingReceiptImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsAccessorial::class => \ShipStream\Ups\Api\Normalizer\PackageResultsAccessorialNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsSimpleRate::class => \ShipStream\Ups\Api\Normalizer\PackageResultsSimpleRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsForm::class => \ShipStream\Ups\Api\Normalizer\PackageResultsFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsFormImage::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsFormImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FormImage::class => \ShipStream\Ups\Api\Normalizer\FormImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HighValueReportImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\HighValueReportImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODTurnInPageImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\CODTurnInPageImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\ImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsItemizedCharges::class => \ShipStream\Ups\Api\Normalizer\PackageResultsItemizedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsNegotiatedCharges::class => \ShipStream\Ups\Api\Normalizer\PackageResultsNegotiatedChargesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageResultsRateModifier::class => \ShipStream\Ups\Api\Normalizer\PackageResultsRateModifierNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsControlLogReceipt::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsControlLogReceiptNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ControlLogReceiptImageFormat::class => \ShipStream\Ups\Api\Normalizer\ControlLogReceiptImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsForm::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsCODTurnInPage::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsCODTurnInPageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODTurnInPageImage::class => \ShipStream\Ups\Api\Normalizer\CODTurnInPageImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsHighValueReport::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsHighValueReportNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HighValueReportImage::class => \ShipStream\Ups\Api\Normalizer\HighValueReportImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VOIDSHIPMENTRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\VOIDSHIPMENTRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VOIDSHIPMENTResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\VOIDSHIPMENTResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentRequest::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentRequestRequest::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidRequestTransactionReference::class => \ShipStream\Ups\Api\Normalizer\VoidRequestTransactionReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentRequestVoidShipment::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestVoidShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentResponse::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentResponseResponse::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidResponseResponseStatus::class => \ShipStream\Ups\Api\Normalizer\VoidResponseResponseStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidResponseTransactionReference::class => \ShipStream\Ups\Api\Normalizer\VoidResponseTransactionReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentResponseSummaryResult::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseSummaryResultNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SummaryResultStatus::class => \ShipStream\Ups\Api\Normalizer\SummaryResultStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\VoidShipmentResponsePackageLevelResult::class => \ShipStream\Ups\Api\Normalizer\VoidShipmentResponsePackageLevelResultNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageLevelResultStatus::class => \ShipStream\Ups\Api\Normalizer\PackageLevelResultStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LABELRECOVERYRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\LABELRECOVERYRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LABELRECOVERYResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\LABELRECOVERYResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequest::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequestRequest::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LRRequestTransactionReference::class => \ShipStream\Ups\Api\Normalizer\LRRequestTransactionReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequestLabelSpecification::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestLabelSpecificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryLabelSpecificationLabelImageFormat::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryLabelSpecificationLabelImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryLabelSpecificationLabelStockSize::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryLabelSpecificationLabelStockSizeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequestTranslate::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestTranslateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequestLabelDelivery::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestLabelDeliveryNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequestReferenceValues::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestReferenceValuesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ReferenceValuesReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ReferenceValuesReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryRequestUPSPremiumCareForm::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestUPSPremiumCareFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponse::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponseResponse::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LRResponseResponseStatus::class => \ShipStream\Ups\Api\Normalizer\LRResponseResponseStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LRResponseTransactionReference::class => \ShipStream\Ups\Api\Normalizer\LRResponseTransactionReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponseLabelResults::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseLabelResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelResultsLabelImage::class => \ShipStream\Ups\Api\Normalizer\LabelResultsLabelImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelImageLabelImageFormat::class => \ShipStream\Ups\Api\Normalizer\LabelImageLabelImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelResultsMailInnovationsLabelImage::class => \ShipStream\Ups\Api\Normalizer\LabelResultsMailInnovationsLabelImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\MailInnovationsLabelImageLabelImageFormat::class => \ShipStream\Ups\Api\Normalizer\MailInnovationsLabelImageLabelImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelResultsReceipt::class => \ShipStream\Ups\Api\Normalizer\LabelResultsReceiptNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ReceiptImage::class => \ShipStream\Ups\Api\Normalizer\ReceiptImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ReceiptImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\ReceiptImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelResultsForm::class => \ShipStream\Ups\Api\Normalizer\LabelResultsFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LRFormImage::class => \ShipStream\Ups\Api\Normalizer\LRFormImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponseCODTurnInPage::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseCODTurnInPageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LRCODTurnInPageImage::class => \ShipStream\Ups\Api\Normalizer\LRCODTurnInPageImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LRCODTurnInPageImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\LRCODTurnInPageImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponseForm::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseFormNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryFormImage::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryFormImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryImageImageFormat::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryImageImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponseHighValueReport::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseHighValueReportNormalizer::class,
        
        \ShipStream\Ups\Api\Model\LabelRecoveryResponseTrackingCandidate::class => \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseTrackingCandidateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TrackingCandidatePickupDateRange::class => \ShipStream\Ups\Api\Normalizer\TrackingCandidatePickupDateRangeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTPICKUPCANCELRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPCANCELRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTPICKUPCANCELResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPCANCELResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightCancelPickupRequest::class => \ShipStream\Ups\Api\Normalizer\FreightCancelPickupRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightCancelPickupRequestRequest::class => \ShipStream\Ups\Api\Normalizer\FreightCancelPickupRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightCancelPickupResponse::class => \ShipStream\Ups\Api\Normalizer\FreightCancelPickupResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightCancelPickupResponseResponse::class => \ShipStream\Ups\Api\Normalizer\FreightCancelPickupResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightCancelStatus::class => \ShipStream\Ups\Api\Normalizer\FreightCancelStatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTPICKUPRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTPICKUPResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequest::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestRequest::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestRequester::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestRequesterNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RequesterPhone::class => \ShipStream\Ups\Api\Normalizer\RequesterPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestShipFrom::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipFromNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestShipTo::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupShipToAddress::class => \ShipStream\Ups\Api\Normalizer\FreightPickupShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentDetail::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipmentDetailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentDetailPackagingType::class => \ShipStream\Ups\Api\Normalizer\ShipmentDetailPackagingTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentDetailWeight::class => \ShipStream\Ups\Api\Normalizer\ShipmentDetailWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\WeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\WeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestExistingShipmentID::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestExistingShipmentIDNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupRequestPOM::class => \ShipStream\Ups\Api\Normalizer\FreightPickupRequestPOMNormalizer::class,
        
        \ShipStream\Ups\Api\Model\POMPickupNotifications::class => \ShipStream\Ups\Api\Normalizer\POMPickupNotificationsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupNotificationsEMailNotification::class => \ShipStream\Ups\Api\Normalizer\PickupNotificationsEMailNotificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupResponse::class => \ShipStream\Ups\Api\Normalizer\FreightPickupResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightPickupResponseResponse::class => \ShipStream\Ups\Api\Normalizer\FreightPickupResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTRATERequestWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTRATERequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTRATEResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTRATEResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequest::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestRequest::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestShipFrom::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipFromNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateShipFromAddress::class => \ShipStream\Ups\Api\Normalizer\FreightRateShipFromAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestShipTo::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateShipToAddress::class => \ShipStream\Ups\Api\Normalizer\FreightRateShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestPaymentInformation::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestPaymentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRatePaymentInformationPayer::class => \ShipStream\Ups\Api\Normalizer\FreightRatePaymentInformationPayerNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PayerAddress::class => \ShipStream\Ups\Api\Normalizer\PayerAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PaymentInformationShipmentBillingOption::class => \ShipStream\Ups\Api\Normalizer\PaymentInformationShipmentBillingOptionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestService::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnitOne::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitOneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitOneType::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitOneTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnitTwo::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitTwoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitTwoType::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitTwoTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestCommodity::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestCommodityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityWeight::class => \ShipStream\Ups\Api\Normalizer\CommodityWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityAdjustedWeight::class => \ShipStream\Ups\Api\Normalizer\CommodityAdjustedWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AdjustedWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\AdjustedWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityDimensions::class => \ShipStream\Ups\Api\Normalizer\CommodityDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityPackagingType::class => \ShipStream\Ups\Api\Normalizer\CommodityPackagingTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityCommodityValue::class => \ShipStream\Ups\Api\Normalizer\CommodityCommodityValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CommodityNMFCCommodity::class => \ShipStream\Ups\Api\Normalizer\CommodityNMFCCommodityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsPickupOptions::class => \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsPickupOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsDeliveryOptions::class => \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsDeliveryOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsOverSeasLeg::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsOverSeasLegNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OverSeasLegDimensions::class => \ShipStream\Ups\Api\Normalizer\OverSeasLegDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\OverSeasLegValue::class => \ShipStream\Ups\Api\Normalizer\OverSeasLegValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ValueCube::class => \ShipStream\Ups\Api\Normalizer\ValueCubeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ValueCWT::class => \ShipStream\Ups\Api\Normalizer\ValueCWTNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsCOD::class => \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsCODNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODCODValue::class => \ShipStream\Ups\Api\Normalizer\CODCODValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODCODPaymentMethod::class => \ShipStream\Ups\Api\Normalizer\CODCODPaymentMethodNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODCODBillingOption::class => \ShipStream\Ups\Api\Normalizer\CODCODBillingOptionNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateCODRemitTo::class => \ShipStream\Ups\Api\Normalizer\FreightRateCODRemitToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RemitToAddress::class => \ShipStream\Ups\Api\Normalizer\RemitToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDangerousGoods::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDangerousGoodsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DangerousGoodsPhone::class => \ShipStream\Ups\Api\Normalizer\DangerousGoodsPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DangerousGoodsTransportationMode::class => \ShipStream\Ups\Api\Normalizer\DangerousGoodsTransportationModeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsSortingAndSegregating::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsSortingAndSegregatingNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsExcessDeclaredValue::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsExcessDeclaredValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsHandlingCharge::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsHandlingChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingChargeAmount::class => \ShipStream\Ups\Api\Normalizer\HandlingChargeAmountNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsAdjustedHeight::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsAdjustedHeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestPickupRequest::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestPickupRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestAlternateRateOptions::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestAlternateRateOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestGFPOptions::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestGFPOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\GFPOptionsOnCallInformation::class => \ShipStream\Ups\Api\Normalizer\GFPOptionsOnCallInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnitWeight::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnits::class => \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponse::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseResponse::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseRate::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateType::class => \ShipStream\Ups\Api\Normalizer\RateTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RateFactor::class => \ShipStream\Ups\Api\Normalizer\RateFactorNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FactorUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\FactorUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseFreightDensityRate::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseFreightDensityRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseCommodity::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseCommodityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseTotalShipmentCharge::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseTotalShipmentChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseBillableShipmentWeight::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseBillableShipmentWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\BillableShipmentWeightUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\BillableShipmentWeightUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseDimensionalWeight::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseDimensionalWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseService::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseAlternateRatesResponse::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseAlternateRatesResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateRatesResponseAlternateRateType::class => \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseAlternateRateTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateRatesResponseRate::class => \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateRatesResponseFreightDensityRate::class => \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseFreightDensityRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateRatesResponseBillableShipmentWeight::class => \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseBillableShipmentWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateRatesResponseTimeInTransit::class => \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseTimeInTransitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseTimeInTransit::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseTimeInTransitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightRateResponseHandlingUnits::class => \ShipStream\Ups\Api\Normalizer\FreightRateResponseHandlingUnitsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTSHIPRequestWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTSHIPRequestWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FREIGHTSHIPResponseWrapper::class => \ShipStream\Ups\Api\Normalizer\FREIGHTSHIPResponseWrapperNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipRequest::class => \ShipStream\Ups\Api\Normalizer\FreightShipRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipRequestRequest::class => \ShipStream\Ups\Api\Normalizer\FreightShipRequestRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipRequestShipment::class => \ShipStream\Ups\Api\Normalizer\FreightShipRequestShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipmentShipFrom::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipFromNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipFromAddress::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipFromAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipmentShipTo::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipToAddress::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipmentPaymentInformation::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipmentPaymentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PaymentInformationPayer::class => \ShipStream\Ups\Api\Normalizer\PaymentInformationPayerNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipPayerAddress::class => \ShipStream\Ups\Api\Normalizer\FreightShipPayerAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PayerPhone::class => \ShipStream\Ups\Api\Normalizer\PayerPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentHandlingUnitOne::class => \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitOneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentHandlingUnitTwo::class => \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitTwoNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentExistingShipmentID::class => \ShipStream\Ups\Api\Normalizer\ShipmentExistingShipmentIDNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ExistingShipmentIDConfirmationNumber::class => \ShipStream\Ups\Api\Normalizer\ExistingShipmentIDConfirmationNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ConfirmationNumberType::class => \ShipStream\Ups\Api\Normalizer\ConfirmationNumberTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentCommodity::class => \ShipStream\Ups\Api\Normalizer\ShipmentCommodityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipCommodityDimensions::class => \ShipStream\Ups\Api\Normalizer\FreightShipCommodityDimensionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentReference::class => \ShipStream\Ups\Api\Normalizer\ShipmentReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ReferenceNumber::class => \ShipStream\Ups\Api\Normalizer\ReferenceNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ReferenceWeight::class => \ShipStream\Ups\Api\Normalizer\ReferenceWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipmentShipmentServiceOptions::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipmentServiceOptionsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsEMailInformation::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsEMailInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EMailInformationEMailType::class => \ShipStream\Ups\Api\Normalizer\EMailInformationEMailTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EMailInformationEMail::class => \ShipStream\Ups\Api\Normalizer\EMailInformationEMailNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CODRemitTo::class => \ShipStream\Ups\Api\Normalizer\CODRemitToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipRemitToAddress::class => \ShipStream\Ups\Api\Normalizer\FreightShipRemitToAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\RemitToPhone::class => \ShipStream\Ups\Api\Normalizer\RemitToPhoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipShipmentServiceOptionsDangerousGoods::class => \ShipStream\Ups\Api\Normalizer\FreightShipShipmentServiceOptionsDangerousGoodsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDeclaredValue::class => \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeclaredValueNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentPickupRequest::class => \ShipStream\Ups\Api\Normalizer\ShipmentPickupRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRequestRequester::class => \ShipStream\Ups\Api\Normalizer\PickupRequestRequesterNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PickupRequestPOM::class => \ShipStream\Ups\Api\Normalizer\PickupRequestPOMNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipPOMPickupNotifications::class => \ShipStream\Ups\Api\Normalizer\FreightShipPOMPickupNotificationsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipPickupNotificationsEMailNotification::class => \ShipStream\Ups\Api\Normalizer\FreightShipPickupNotificationsEMailNotificationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentDocuments::class => \ShipStream\Ups\Api\Normalizer\ShipmentDocumentsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DocumentsImage::class => \ShipStream\Ups\Api\Normalizer\DocumentsImageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ImageType::class => \ShipStream\Ups\Api\Normalizer\ImageTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ImageFormat::class => \ShipStream\Ups\Api\Normalizer\ImageFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ImagePrintFormat::class => \ShipStream\Ups\Api\Normalizer\ImagePrintFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ImagePrintSize::class => \ShipStream\Ups\Api\Normalizer\ImagePrintSizeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DocumentsPackingList::class => \ShipStream\Ups\Api\Normalizer\DocumentsPackingListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackingListShipFrom::class => \ShipStream\Ups\Api\Normalizer\PackingListShipFromNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackingListShipTo::class => \ShipStream\Ups\Api\Normalizer\PackingListShipToNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackingListReference::class => \ShipStream\Ups\Api\Normalizer\PackingListReferenceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackingListHandlingUnit::class => \ShipStream\Ups\Api\Normalizer\PackingListHandlingUnitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitCommodity::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitCommodityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\HandlingUnitUnitOfMeasurement::class => \ShipStream\Ups\Api\Normalizer\HandlingUnitUnitOfMeasurementNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentHandlingUnits::class => \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipResponse::class => \ShipStream\Ups\Api\Normalizer\FreightShipResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipResponseResponse::class => \ShipStream\Ups\Api\Normalizer\FreightShipResponseResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FreightShipResponseShipmentResults::class => \ShipStream\Ups\Api\Normalizer\FreightShipResponseShipmentResultsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsRate::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsFreightDensityRate::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsFreightDensityRateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsTotalShipmentCharge::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsTotalShipmentChargeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsBillableShipmentWeight::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsBillableShipmentWeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsService::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsDocuments::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsDocumentsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DocumentsForms::class => \ShipStream\Ups\Api\Normalizer\DocumentsFormsNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FormsType::class => \ShipStream\Ups\Api\Normalizer\FormsTypeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\FormsFormat::class => \ShipStream\Ups\Api\Normalizer\FormsFormatNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ShipmentResultsTimeInTransit::class => \ShipStream\Ups\Api\Normalizer\ShipmentResultsTimeInTransitNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TimeInTransitRequest::class => \ShipStream\Ups\Api\Normalizer\TimeInTransitRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TimeInTransitResponse::class => \ShipStream\Ups\Api\Normalizer\TimeInTransitResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\ValidationList::class => \ShipStream\Ups\Api\Normalizer\ValidationListNormalizer::class,
        
        \ShipStream\Ups\Api\Model\EmsResponse::class => \ShipStream\Ups\Api\Normalizer\EmsResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\CandidateAddress::class => \ShipStream\Ups\Api\Normalizer\CandidateAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Services::class => \ShipStream\Ups\Api\Normalizer\ServicesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AccessPointInformation::class => \ShipStream\Ups\Api\Normalizer\AccessPointInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Activity::class => \ShipStream\Ups\Api\Normalizer\ActivityNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Address::class => \ShipStream\Ups\Api\Normalizer\AddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\AlternateTrackingNumber::class => \ShipStream\Ups\Api\Normalizer\AlternateTrackingNumberNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryDate::class => \ShipStream\Ups\Api\Normalizer\DeliveryDateNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryInformation::class => \ShipStream\Ups\Api\Normalizer\DeliveryInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\DeliveryTime::class => \ShipStream\Ups\Api\Normalizer\DeliveryTimeNormalizer::class,
        
        \ShipStream\Ups\Api\Model\InquireNumbers::class => \ShipStream\Ups\Api\Normalizer\InquireNumbersNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Location::class => \ShipStream\Ups\Api\Normalizer\LocationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Milestones::class => \ShipStream\Ups\Api\Normalizer\MilestonesNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Package::class => \ShipStream\Ups\Api\Normalizer\PackageNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PackageAddress::class => \ShipStream\Ups\Api\Normalizer\PackageAddressNormalizer::class,
        
        \ShipStream\Ups\Api\Model\PaymentInformation::class => \ShipStream\Ups\Api\Normalizer\PaymentInformationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Service::class => \ShipStream\Ups\Api\Normalizer\ServiceNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Shipment::class => \ShipStream\Ups\Api\Normalizer\ShipmentNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Signature::class => \ShipStream\Ups\Api\Normalizer\SignatureNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Status::class => \ShipStream\Ups\Api\Normalizer\StatusNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SubMilestone::class => \ShipStream\Ups\Api\Normalizer\SubMilestoneNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TrackApiResponse::class => \ShipStream\Ups\Api\Normalizer\TrackApiResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TrackResponse::class => \ShipStream\Ups\Api\Normalizer\TrackResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Warning::class => \ShipStream\Ups\Api\Normalizer\WarningNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Weight::class => \ShipStream\Ups\Api\Normalizer\WeightNormalizer::class,
        
        \ShipStream\Ups\Api\Model\Destination::class => \ShipStream\Ups\Api\Normalizer\DestinationNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TrackSubsServiceRequest::class => \ShipStream\Ups\Api\Normalizer\TrackSubsServiceRequestNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TrackSubsServiceResponse::class => \ShipStream\Ups\Api\Normalizer\TrackSubsServiceResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\TrackSubsServiceErrorResponse::class => \ShipStream\Ups\Api\Normalizer\TrackSubsServiceErrorResponseNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SecurityV1OauthTokenPostBody::class => \ShipStream\Ups\Api\Normalizer\SecurityV1OauthTokenPostBodyNormalizer::class,
        
        \ShipStream\Ups\Api\Model\SecurityV1OauthRefreshPostBody::class => \ShipStream\Ups\Api\Normalizer\SecurityV1OauthRefreshPostBodyNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \ShipStream\Ups\Api\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \ShipStream\Ups\Api\Normalizer\XAVRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RequestTransactionReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RequestTransactionReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVRequestAddressKeyFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVRequestAddressKeyFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ResponseResponseStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ResponseResponseStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ResponseAlertNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ResponseAlertNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ResponseTransactionReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ResponseTransactionReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVResponseAddressClassificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVResponseAddressClassificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\XAVResponseCandidateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\XAVResponseCandidateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CandidateAddressClassificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CandidateAddressClassificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CandidateAddressKeyFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CandidateAddressKeyFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ErrorResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ErrorResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ErrorResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ErrorResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ErrorNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ErrorNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseChemicalDataNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalReferenceDataResponseChemicalDataNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalDataChemicalDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalDataChemicalDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalDataProperShippingNameDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalDataProperShippingNameDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChemicalDataPackageQuantityLimitDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChemicalDataPackageQuantityLimitDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYAPCRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYAPCRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYAPCResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DANGEROUSGOODSUTILITYAPCResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckRequestShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentShipFromAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentShipFromAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentPackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckShipmentPackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackagePackageWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackagePackageWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageChemicalRecordNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageChemicalRecordNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ResponseAlertDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ResponseAlertDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlertDetailElementLevelInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlertDetailElementLevelInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ElementLevelInformationElementIdentifierNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ElementLevelInformationElementIdentifierNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponseServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponsePackageResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AcceptanceAuditPreCheckResponsePackageResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsChemicalRecordResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsChemicalRecordResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LandedCostRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LandedCostRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LandedCostRequestShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LandedCostRequestShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RequestShipmentItemsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RequestShipmentItemsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LandedCostResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LandedCostResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LandedCostResponseShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LandedCostResponseShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LandedCostResponseShipmentPerfStatsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LandedCostResponseShipmentPerfStatsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BrokerageFeeItemsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BrokerageFeeItemsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ResponseShipmentItemsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ResponseShipmentItemsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ErrorsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ErrorsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LOCATORRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LOCATORRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LOCATORResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LOCATORResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestOriginAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestOriginAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginAddressGeocodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginAddressGeocodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginAddressAddressKeyFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginAddressAddressKeyFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestTranslateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestTranslateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestLocationSearchCriteriaNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestLocationSearchCriteriaNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaSearchOptionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaSearchOptionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SearchOptionOptionTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SearchOptionOptionTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SearchOptionOptionCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SearchOptionOptionCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SearchOptionRelationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SearchOptionRelationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaServiceSearchNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaServiceSearchNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceSearchServiceCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceSearchServiceCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceSearchServiceOptionCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceSearchServiceOptionCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaFreightWillCallSearchNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaFreightWillCallSearchNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightWillCallSearchFacilityAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightWillCallSearchFacilityAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaAccessPointSearchNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaAccessPointSearchNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointSearchIncludeCriteriaNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointSearchIncludeCriteriaNormalizer(),
            \ShipStream\Ups\Api\Normalizer\IncludeCriteriaMerchantAccountNumberListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\IncludeCriteriaMerchantAccountNumberListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\IncludeCriteriaSearchFilterNormalizer::class => new \ShipStream\Ups\Api\Normalizer\IncludeCriteriaSearchFilterNormalizer(),
            \ShipStream\Ups\Api\Normalizer\IncludeCriteriaServiceOfferingListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\IncludeCriteriaServiceOfferingListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceOfferingListServiceOfferingNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceOfferingListServiceOfferingNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointSearchExcludeFromResultNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointSearchExcludeFromResultNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExcludeFromResultPostalCodeListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExcludeFromResultPostalCodeListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PostalCodeListPostalCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PostalCodeListPostalCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaOpenTimeCriteriaNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationSearchCriteriaOpenTimeCriteriaNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestSortCriteriaNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestSortCriteriaNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorRequestServiceGeoUnitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorRequestServiceGeoUnitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ResponseErrorNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ResponseErrorNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ErrorErrorLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ErrorErrorLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorResponseGeocodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorResponseGeocodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocatorResponseSearchResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocatorResponseSearchResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SearchResultsGeocodeCandidateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SearchResultsGeocodeCandidateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GeocodeCandidateAddressKeyFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GeocodeCandidateAddressKeyFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GeocodeCandidateGeocodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GeocodeCandidateGeocodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SearchResultsDropLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SearchResultsDropLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationIVRNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationIVRNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationGeocodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationGeocodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationAddressKeyFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationAddressKeyFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationLocationAttributeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationLocationAttributeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationAttributeOptionTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationAttributeOptionTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationAttributeOptionCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationAttributeOptionCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OptionCodeTransportationPickUpScheduleNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OptionCodeTransportationPickUpScheduleNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TransportationPickUpSchedulePickUpNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TransportationPickUpSchedulePickUpNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickUpPickUpDetailsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickUpPickUpDetailsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationDistanceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationDistanceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DistanceUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DistanceUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationSpecialInstructionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationSpecialInstructionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationAdditionalCommentsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationAdditionalCommentsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AdditionalCommentsCommentTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AdditionalCommentsCommentTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationOperatingHoursNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationOperatingHoursNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OperatingHoursStandardHoursNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OperatingHoursStandardHoursNormalizer(),
            \ShipStream\Ups\Api\Normalizer\StandardHoursDayOfWeekNormalizer::class => new \ShipStream\Ups\Api\Normalizer\StandardHoursDayOfWeekNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationLocalizedInstructionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationLocalizedInstructionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationPromotionInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationPromotionInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationSortCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationSortCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationServiceOfferingListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationServiceOfferingListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationAccessPointInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationAccessPointInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointInformationBusinessClassificationListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointInformationBusinessClassificationListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BusinessClassificationListBusinessClassificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BusinessClassificationListBusinessClassificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointInformationAccessPointStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointInformationAccessPointStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointInformationPrivateNetworkListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointInformationPrivateNetworkListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PrivateNetworkListPrivateNetworkNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PrivateNetworkListPrivateNetworkNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointInformationAvailabilityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointInformationAvailabilityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailabilityShippingAvailabilityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailabilityShippingAvailabilityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShippingAvailabilityUnavailableReasonNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShippingAvailabilityUnavailableReasonNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailabilityDCRAvailabilityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailabilityDCRAvailabilityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DCRAvailabilityUnavailableReasonNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DCRAvailabilityUnavailableReasonNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropLocationLocationImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropLocationLocationImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SearchResultsAvailableLocationAttributesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SearchResultsAvailableLocationAttributesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionCodeTransportationPickUpScheduleNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesOptionCodeTransportationPickUpScheduleNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesTransportationPickUpSchedulePickUpNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesTransportationPickUpSchedulePickUpNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesPickUpPickUpDetailsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AvailableLocationAttributesPickUpPickUpDetailsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenerateTokenSuccessResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenerateTokenSuccessResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RefreshTokenSuccessResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RefreshTokenSuccessResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTDeleteRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTDeleteRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTDeleteResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTDeleteResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeleteRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeleteRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeleteRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeleteRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeleteResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeleteResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeleteResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeleteResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestFormsHistoryDocumentIDNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryRequestFormsHistoryDocumentIDNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PushToImageRepositoryResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTUploadRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTUploadRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTUploadResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PAPERLESSDOCUMENTUploadResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UploadRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UploadRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UploadRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UploadRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UploadRequestUserCreatedFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UploadRequestUserCreatedFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UploadResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UploadResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UploadResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UploadResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UploadResponseFormsHistoryDocumentIDNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UploadResponseFormsHistoryDocumentIDNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateRequestShipperAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateRequestShipperAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateRequestPickupAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateRequestPickupAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateRequestPickupDateInfoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateRequestPickupDateInfoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateResponseRateResultNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateResponseRateResultNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateResultChargeDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateResultChargeDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateResultTaxChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateResultTaxChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRateResponseWeekendServiceTerritoryNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRateResponseWeekendServiceTerritoryNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPCancelRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPCancelRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPCancelResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPCancelResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCancelRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCancelRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCancelRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCancelRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCancelResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCancelResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCancelResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCancelResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCancelResponseGWNStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCancelResponseGWNStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPCreationRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPCreationRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPCreationResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPCreationResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestShipperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestShipperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipperAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipperAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipperChargeCardNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipperChargeCardNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ChargeCardCardAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ChargeCardCardAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupDateInfoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupDateInfoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupAddressPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupAddressPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupPieceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestPickupPieceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTotalWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTotalWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTrackingDataNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTrackingDataNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTrackingDataWithReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestTrackingDataWithReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationRequestFreightOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationRequestFreightOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightOptionsShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightOptionsShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightOptionsDestinationAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightOptionsDestinationAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightOptionsShipmentDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightOptionsShipmentDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentDetailPalletInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentDetailPalletInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PalletInformationDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PalletInformationDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DimensionsUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DimensionsUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationResponseWeekendServiceTerritoryNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationResponseWeekendServiceTerritoryNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationResponseRateStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationResponseRateStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupCreationResponseRateResultNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupCreationResponseRateResultNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateResultDisclaimerNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateResultDisclaimerNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPPolDivRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPPolDivRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPPolDivResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPPolDivResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetPoliticalDivision1ListResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPServCenterRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPServCenterRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPServCenterResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPServCenterResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestPickupPieceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestPickupPieceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestOriginAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestOriginAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginAddressOriginSearchCriteriaNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginAddressOriginSearchCriteriaNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestDestinationAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesRequestDestinationAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseServiceCenterLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupGetServiceCenterFacilitiesResponseServiceCenterLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceCenterLocationDropOffFacilitiesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceCenterLocationDropOffFacilitiesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesFacilityTimeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesFacilityTimeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FacilityTimeDayOfWeekNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FacilityTimeDayOfWeekNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesLocalizedInstructionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesLocalizedInstructionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesDistanceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DropOffFacilitiesDistanceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceCenterLocationPickupFacilitiesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceCenterLocationPickupFacilitiesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupFacilitiesAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupFacilitiesAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupFacilitiesFacilityTimeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupFacilitiesFacilityTimeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupFacilitiesFacilityTimeDayOfWeekNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupFacilitiesFacilityTimeDayOfWeekNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPPendingRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPPendingRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PICKUPPendingResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PICKUPPendingResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupPendingStatusRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupPendingStatusRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupPendingStatusRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupPendingStatusRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponsePendingStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupPendingStatusResponsePendingStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PRENOTIFICATIONRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PRENOTIFICATIONRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PRENOTIFICATIONResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PRENOTIFICATIONResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationRequestShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationRequestShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentShipFromAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentShipFromAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentPackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationShipmentPackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationPackageChemicalRecordNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationPackageChemicalRecordNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreNotificationResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreNotificationResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QUANTUMVIEWRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QUANTUMVIEWRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QUANTUMVIEWResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QUANTUMVIEWResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewRequestSubscriptionRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewRequestSubscriptionRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionRequestDateTimeRangeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionRequestDateTimeRangeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewResponseQuantumViewEventsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewResponseQuantumViewEventsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\QuantumViewEventsSubscriptionEventsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\QuantumViewEventsSubscriptionEventsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionEventsSubscriptionStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionEventsSubscriptionStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionEventsDateRangeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionEventsDateRangeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionEventsSubscriptionFileNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionEventsSubscriptionFileNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionFileStatusTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionFileStatusTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionFileManifestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionFileManifestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestShipperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestShipperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestShipperAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestShipperAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestPackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestPackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageActivityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageActivityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestPackageDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestPackageDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageDimensionalWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageDimensionalWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DimensionalWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DimensionalWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestPackagePackageWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestPackagePackageWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestPackageReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestPackageReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestPackagePackageServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestPackagePackageServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestPackageServiceOptionsCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestPackageServiceOptionsCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODCODAmountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODCODAmountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsInsuredValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsInsuredValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCallTagARSNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCallTagARSNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestCustomsValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestCustomsValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestBillToAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestBillToAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ManifestUAPAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ManifestUAPAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UAPAddressAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UAPAddressAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionFileOriginNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionFileOriginNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginPackageReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginPackageReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginShipmentReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginShipmentReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginActivityLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginActivityLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ActivityLocationAddressArtifactFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ActivityLocationAddressArtifactFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OriginBillToAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OriginBillToAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionFileExceptionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionFileExceptionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExceptionPackageReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExceptionPackageReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExceptionShipmentReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExceptionShipmentReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExceptionUpdatedAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExceptionUpdatedAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UpdatedAddressAddressExtendedInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UpdatedAddressAddressExtendedInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExceptionResolutionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExceptionResolutionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExceptionActivityLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExceptionActivityLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExceptionBillToAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExceptionBillToAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionFileDeliveryNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionFileDeliveryNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryPackageReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryPackageReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryShipmentReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryShipmentReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryActivityLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryActivityLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryDeliveryLocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryDeliveryLocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryLocationAddressArtifactFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryLocationAddressArtifactFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AddressArtifactFormatAddressExtendedInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AddressArtifactFormatAddressExtendedInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryBillToAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryBillToAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubscriptionFileGenericNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubscriptionFileGenericNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericShipmentReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericShipmentReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericPackageReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericPackageReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericActivityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericActivityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericBillToAccountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericBillToAccountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GenericFailureNotificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GenericFailureNotificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FailureNotificationFailureNotificationCodeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FailureNotificationFailureNotificationCodeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RATERequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RATERequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RATEResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RATEResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateRequestPickupTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateRequestPickupTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateRequestCustomerClassificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateRequestCustomerClassificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateRequestShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateRequestShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentShipperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentShipperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipperAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipperAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentShipFromNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentShipFromNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipFromAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipFromAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentAlternateDeliveryAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentAlternateDeliveryAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateAlternateDeliveryAddressAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateAlternateDeliveryAddressAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipmentIndicationTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipmentIndicationTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentPaymentDetailsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentPaymentDetailsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PaymentDetailsShipmentChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PaymentDetailsShipmentChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentChargeBillShipperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentChargeBillShipperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillReceiverNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillReceiverNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BillReceiverAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BillReceiverAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentChargeBillThirdPartyNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentChargeBillThirdPartyNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateBillThirdPartyAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateBillThirdPartyAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentFRSPaymentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentFRSPaymentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FRSPaymentInformationTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FRSPaymentInformationTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FRSPaymentInformationAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FRSPaymentInformationAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentFreightShipmentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentFreightShipmentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipmentInformationFreightDensityInfoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipmentInformationFreightDensityInfoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightDensityInfoAdjustedHeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightDensityInfoAdjustedHeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AdjustedHeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AdjustedHeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightDensityInfoHandlingUnitsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightDensityInfoHandlingUnitsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitsTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitsTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitsDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitsDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitsUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitsUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipmentTotalWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipmentTotalWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentTotalWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentTotalWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentPackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentPackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackagePackagingTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackagePackagingTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageDimWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageDimWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DimWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DimWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageCommodityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageCommodityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityNMFCNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityNMFCNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatePackagePackageServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatePackagePackageServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDeliveryConfirmationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDeliveryConfirmationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsAccessPointCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsAccessPointCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDeclaredValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDeclaredValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsShipperDeclaredValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsShipperDeclaredValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsInsuranceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsInsuranceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InsuranceBasicFlexibleParcelIndicatorNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InsuranceBasicFlexibleParcelIndicatorNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InsuranceExtendedFlexibleParcelIndicatorNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InsuranceExtendedFlexibleParcelIndicatorNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InsuranceTimeInTransitFlexibleParcelIndicatorNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InsuranceTimeInTransitFlexibleParcelIndicatorNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsHazMatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsHazMatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HazMatHazMatChemicalRecordNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HazMatHazMatChemicalRecordNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDryIceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatePackageServiceOptionsDryIceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DryIceDryIceWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DryIceDryIceWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DryIceWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DryIceWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageSimpleRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageSimpleRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatePackageUPSPremierNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatePackageUPSPremierNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsAccessPointCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsAccessPointCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCODCODAmountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsCODCODAmountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentServiceOptionsDeliveryConfirmationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentServiceOptionsDeliveryConfirmationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsPickupOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsPickupOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeliveryOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeliveryOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateShipmentServiceOptionsRestrictedArticlesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateShipmentServiceOptionsRestrictedArticlesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsImportControlNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsImportControlNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsReturnServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsReturnServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipmentRatingOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipmentRatingOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentInvoiceLineTotalNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentInvoiceLineTotalNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentPromotionalDiscountInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentPromotionalDiscountInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentDeliveryTimeInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentDeliveryTimeInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryTimeInformationPickupNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryTimeInformationPickupNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryTimeInformationReturnContractServicesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryTimeInformationReturnContractServicesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateResponseRatedShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateResponseRatedShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentDisclaimerNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentDisclaimerNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentRatedShipmentAlertNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentRatedShipmentAlertNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentBillingWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentBillingWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BillingWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BillingWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentTransportationChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentTransportationChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentBaseServiceChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentBaseServiceChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentItemizedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentItemizedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentFRSShipmentDataNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentFRSShipmentDataNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FRSShipmentDataTransportationChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FRSShipmentDataTransportationChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TransportationChargesGrossChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TransportationChargesGrossChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TransportationChargesDiscountAmountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TransportationChargesDiscountAmountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TransportationChargesNetChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TransportationChargesNetChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FRSShipmentDataFreightDensityRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FRSShipmentDataFreightDensityRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FRSShipmentDataHandlingUnitsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FRSShipmentDataHandlingUnitsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitsAdjustedHeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitsAdjustedHeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageBaseServiceChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageBaseServiceChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentServiceOptionsChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentServiceOptionsChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentTaxChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentTaxChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentTotalChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentTotalChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentTotalChargesWithTaxesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentTotalChargesWithTaxesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentNegotiatedRateChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentNegotiatedRateChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesItemizedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesItemizedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTaxChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTaxChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTotalChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTotalChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTotalChargesWithTaxesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NegotiatedRateChargesTotalChargesWithTaxesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentRatedPackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentRatedPackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageTransportationChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageTransportationChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageServiceOptionsChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageServiceOptionsChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageTotalChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageTotalChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageBillingWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageBillingWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageBillingWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageBillingWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageAccessorialNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageAccessorialNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageItemizedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageItemizedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageRateModifierNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageRateModifierNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageNegotiatedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageNegotiatedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NegotiatedChargesItemizedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NegotiatedChargesItemizedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedPackageSimpleRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedPackageSimpleRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RatedShipmentTimeInTransitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RatedShipmentTimeInTransitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TimeInTransitServiceSummaryNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TimeInTransitServiceSummaryNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceSummaryServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceSummaryServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceSummaryEstimatedArrivalNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceSummaryEstimatedArrivalNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EstimatedArrivalArrivalNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EstimatedArrivalArrivalNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EstimatedArrivalPickupNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EstimatedArrivalPickupNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SHIPRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SHIPRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SHIPResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SHIPResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentRequestShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentRequestShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentReturnServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentReturnServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipperPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipperPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipToPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipToPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentAlternateDeliveryAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentAlternateDeliveryAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateDeliveryAddressAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateDeliveryAddressAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipFromNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipFromNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipFromTaxIDTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipFromTaxIDTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipFromPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipFromPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipFromVendorInfoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipFromVendorInfoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentPaymentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentPaymentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PaymentInformationShipmentChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PaymentInformationShipmentChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillShipperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillShipperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BillShipperCreditCardNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BillShipperCreditCardNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CreditCardAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CreditCardAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillThirdPartyNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargeBillThirdPartyNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BillThirdPartyAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BillThirdPartyAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentFRSPaymentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentFRSPaymentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentDGSignatoryInfoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentDGSignatoryInfoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsNotificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsNotificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NotificationEMailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NotificationEMailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NotificationVoiceMessageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NotificationVoiceMessageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NotificationTextMessageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NotificationTextMessageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\NotificationLocaleNormalizer::class => new \ShipStream\Ups\Api\Normalizer\NotificationLocaleNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsLabelDeliveryNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsLabelDeliveryNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelDeliveryEMailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelDeliveryEMailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsInternationalFormsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsInternationalFormsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsUserCreatedFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsUserCreatedFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsUPSPremiumCareFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsUPSPremiumCareFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UPSPremiumCareFormLanguageForUPSPremiumCareNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UPSPremiumCareFormLanguageForUPSPremiumCareNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsCN22FormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsCN22FormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CN22FormCN22ContentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CN22FormCN22ContentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CN22ContentCN22ContentWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CN22ContentCN22ContentWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CN22ContentWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CN22ContentWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsEEIFilingOptionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsEEIFilingOptionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EEIFilingOptionUPSFiledNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EEIFilingOptionUPSFiledNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UPSFiledPOANormalizer::class => new \ShipStream\Ups\Api\Normalizer\UPSFiledPOANormalizer(),
            \ShipStream\Ups\Api\Normalizer\EEIFilingOptionShipperFiledNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EEIFilingOptionShipperFiledNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsContactsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsContactsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ContactsForwardAgentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ContactsForwardAgentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ForwardAgentAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ForwardAgentAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ContactsUltimateConsigneeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ContactsUltimateConsigneeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UltimateConsigneeAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UltimateConsigneeAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UltimateConsigneeUltimateConsigneeTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UltimateConsigneeUltimateConsigneeTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ContactsIntermediateConsigneeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ContactsIntermediateConsigneeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\IntermediateConsigneeAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\IntermediateConsigneeAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ContactsProducerNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ContactsProducerNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProducerAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProducerAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProducerPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProducerPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ContactsSoldToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ContactsSoldToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SoldToPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SoldToPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SoldToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SoldToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsProductNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsProductNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductUnitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductUnitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UnitUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UnitUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductNetCostDateRangeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductNetCostDateRangeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductProductWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductProductWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductScheduleBNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductScheduleBNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ScheduleBUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ScheduleBUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductExcludeFromFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductExcludeFromFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductPackingListInfoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductPackingListInfoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackingListInfoPackageAssociatedNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackingListInfoPackageAssociatedNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ProductEEIInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ProductEEIInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EEIInformationLicenseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EEIInformationLicenseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EEIInformationDDTCInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EEIInformationDDTCInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DDTCInformationUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DDTCInformationUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsDiscountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsDiscountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsFreightChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsFreightChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsInsuranceChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsInsuranceChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsOtherChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsOtherChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InternationalFormsBlanketPeriodNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InternationalFormsBlanketPeriodNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeliveryConfirmationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeliveryConfirmationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsLabelMethodNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsLabelMethodNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsPreAlertNotificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsPreAlertNotificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreAlertNotificationEMailMessageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreAlertNotificationEMailMessageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreAlertNotificationVoiceMessageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreAlertNotificationVoiceMessageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreAlertNotificationTextMessageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreAlertNotificationTextMessageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PreAlertNotificationLocaleNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PreAlertNotificationLocaleNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsRestrictedArticlesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsRestrictedArticlesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentPackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentPackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackagePackagingNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackagePackagingNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageUPSPremierNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageUPSPremierNormalizer(),
            \ShipStream\Ups\Api\Normalizer\UPSPremierHandlingInstructionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\UPSPremierHandlingInstructionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackagePackageServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackagePackageServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDeliveryConfirmationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDeliveryConfirmationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDeclaredValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDeclaredValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeclaredValueTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeclaredValueTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsCODCODAmountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsCODCODAmountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsNotificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsNotificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsNotificationEMailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsNotificationEMailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsHazMatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsHazMatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDryIceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageServiceOptionsDryIceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageHazMatPackageInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageHazMatPackageInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentRequestLabelSpecificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentRequestLabelSpecificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelSpecificationLabelImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelSpecificationLabelImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelSpecificationLabelStockSizeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelSpecificationLabelStockSizeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelSpecificationInstructionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelSpecificationInstructionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentRequestReceiptSpecificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentRequestReceiptSpecificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ReceiptSpecificationImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ReceiptSpecificationImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResponseShipmentResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResponseShipmentResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsDisclaimerNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsDisclaimerNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsShipmentChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsShipmentChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesBaseServiceChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesBaseServiceChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesTransportationChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesTransportationChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesItemizedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesItemizedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesServiceOptionsChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesServiceOptionsChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesTaxChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesTaxChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesTotalChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesTotalChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentChargesTotalChargesWithTaxesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentChargesTotalChargesWithTaxesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsNegotiatedRateChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsNegotiatedRateChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsFRSShipmentDataNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsFRSShipmentDataNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsBillingWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsBillingWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsPackageResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsPackageResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsBaseServiceChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsBaseServiceChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsServiceOptionsChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsServiceOptionsChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsShippingLabelNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsShippingLabelNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShippingLabelImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShippingLabelImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsShippingReceiptNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsShippingReceiptNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShippingReceiptImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShippingReceiptImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsAccessorialNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsAccessorialNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsSimpleRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsSimpleRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsFormImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsFormImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FormImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FormImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HighValueReportImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HighValueReportImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODTurnInPageImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODTurnInPageImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsItemizedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsItemizedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsNegotiatedChargesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsNegotiatedChargesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageResultsRateModifierNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageResultsRateModifierNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsControlLogReceiptNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsControlLogReceiptNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ControlLogReceiptImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ControlLogReceiptImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsCODTurnInPageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsCODTurnInPageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODTurnInPageImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODTurnInPageImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsHighValueReportNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsHighValueReportNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HighValueReportImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HighValueReportImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VOIDSHIPMENTRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VOIDSHIPMENTRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VOIDSHIPMENTResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VOIDSHIPMENTResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidRequestTransactionReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidRequestTransactionReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestVoidShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentRequestVoidShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidResponseResponseStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidResponseResponseStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidResponseTransactionReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidResponseTransactionReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseSummaryResultNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentResponseSummaryResultNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SummaryResultStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SummaryResultStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\VoidShipmentResponsePackageLevelResultNormalizer::class => new \ShipStream\Ups\Api\Normalizer\VoidShipmentResponsePackageLevelResultNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageLevelResultStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageLevelResultStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LABELRECOVERYRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LABELRECOVERYRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LABELRECOVERYResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LABELRECOVERYResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LRRequestTransactionReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LRRequestTransactionReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestLabelSpecificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestLabelSpecificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryLabelSpecificationLabelImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryLabelSpecificationLabelImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryLabelSpecificationLabelStockSizeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryLabelSpecificationLabelStockSizeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestTranslateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestTranslateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestLabelDeliveryNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestLabelDeliveryNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestReferenceValuesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestReferenceValuesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ReferenceValuesReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ReferenceValuesReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestUPSPremiumCareFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryRequestUPSPremiumCareFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LRResponseResponseStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LRResponseResponseStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LRResponseTransactionReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LRResponseTransactionReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseLabelResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseLabelResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelResultsLabelImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelResultsLabelImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelImageLabelImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelImageLabelImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelResultsMailInnovationsLabelImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelResultsMailInnovationsLabelImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\MailInnovationsLabelImageLabelImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\MailInnovationsLabelImageLabelImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelResultsReceiptNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelResultsReceiptNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ReceiptImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ReceiptImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ReceiptImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ReceiptImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelResultsFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelResultsFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LRFormImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LRFormImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseCODTurnInPageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseCODTurnInPageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LRCODTurnInPageImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LRCODTurnInPageImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LRCODTurnInPageImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LRCODTurnInPageImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseFormNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseFormNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryFormImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryFormImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryImageImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryImageImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseHighValueReportNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseHighValueReportNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseTrackingCandidateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LabelRecoveryResponseTrackingCandidateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TrackingCandidatePickupDateRangeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TrackingCandidatePickupDateRangeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPCANCELRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPCANCELRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPCANCELResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPCANCELResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightCancelPickupRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightCancelPickupRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightCancelPickupRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightCancelPickupRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightCancelPickupResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightCancelPickupResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightCancelPickupResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightCancelPickupResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightCancelStatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightCancelStatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTPICKUPResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestRequesterNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestRequesterNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RequesterPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RequesterPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipFromNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipFromNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipmentDetailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestShipmentDetailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentDetailPackagingTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentDetailPackagingTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentDetailWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentDetailWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\WeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\WeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestExistingShipmentIDNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestExistingShipmentIDNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupRequestPOMNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupRequestPOMNormalizer(),
            \ShipStream\Ups\Api\Normalizer\POMPickupNotificationsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\POMPickupNotificationsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupNotificationsEMailNotificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupNotificationsEMailNotificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightPickupResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightPickupResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTRATERequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTRATERequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTRATEResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTRATEResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipFromNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipFromNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateShipFromAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateShipFromAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestPaymentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestPaymentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRatePaymentInformationPayerNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRatePaymentInformationPayerNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PayerAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PayerAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PaymentInformationShipmentBillingOptionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PaymentInformationShipmentBillingOptionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitOneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitOneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitOneTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitOneTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitTwoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitTwoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitTwoTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitTwoTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestCommodityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestCommodityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityAdjustedWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityAdjustedWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AdjustedWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AdjustedWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityPackagingTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityPackagingTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityCommodityValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityCommodityValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CommodityNMFCCommodityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CommodityNMFCCommodityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsPickupOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsPickupOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsDeliveryOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsDeliveryOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsOverSeasLegNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsOverSeasLegNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OverSeasLegDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OverSeasLegDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\OverSeasLegValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\OverSeasLegValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ValueCubeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ValueCubeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ValueCWTNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ValueCWTNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsCODNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipmentServiceOptionsCODNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODCODValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODCODValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODCODPaymentMethodNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODCODPaymentMethodNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODCODBillingOptionNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODCODBillingOptionNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateCODRemitToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateCODRemitToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RemitToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RemitToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDangerousGoodsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDangerousGoodsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DangerousGoodsPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DangerousGoodsPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DangerousGoodsTransportationModeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DangerousGoodsTransportationModeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsSortingAndSegregatingNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsSortingAndSegregatingNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsExcessDeclaredValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsExcessDeclaredValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsHandlingChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsHandlingChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingChargeAmountNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingChargeAmountNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsAdjustedHeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsAdjustedHeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestPickupRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestPickupRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestAlternateRateOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestAlternateRateOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestGFPOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestGFPOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\GFPOptionsOnCallInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\GFPOptionsOnCallInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateRequestHandlingUnitsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RateFactorNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RateFactorNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FactorUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FactorUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseFreightDensityRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseFreightDensityRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseCommodityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseCommodityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseTotalShipmentChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseTotalShipmentChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseBillableShipmentWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseBillableShipmentWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\BillableShipmentWeightUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\BillableShipmentWeightUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseDimensionalWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseDimensionalWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseAlternateRatesResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseAlternateRatesResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseAlternateRateTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseAlternateRateTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseFreightDensityRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseFreightDensityRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseBillableShipmentWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseBillableShipmentWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseTimeInTransitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateRatesResponseTimeInTransitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseTimeInTransitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseTimeInTransitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightRateResponseHandlingUnitsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightRateResponseHandlingUnitsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTSHIPRequestWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTSHIPRequestWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FREIGHTSHIPResponseWrapperNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FREIGHTSHIPResponseWrapperNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipRequestRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipRequestRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipRequestShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipRequestShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipFromNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipFromNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipFromAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipFromAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipmentPaymentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipmentPaymentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PaymentInformationPayerNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PaymentInformationPayerNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipPayerAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipPayerAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PayerPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PayerPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitOneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitOneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitTwoNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitTwoNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentExistingShipmentIDNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentExistingShipmentIDNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ExistingShipmentIDConfirmationNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ExistingShipmentIDConfirmationNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ConfirmationNumberTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ConfirmationNumberTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentCommodityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentCommodityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipCommodityDimensionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipCommodityDimensionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ReferenceNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ReferenceNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ReferenceWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ReferenceWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipmentServiceOptionsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipmentShipmentServiceOptionsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsEMailInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsEMailInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EMailInformationEMailTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EMailInformationEMailTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EMailInformationEMailNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EMailInformationEMailNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CODRemitToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CODRemitToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipRemitToAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipRemitToAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\RemitToPhoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\RemitToPhoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipShipmentServiceOptionsDangerousGoodsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipShipmentServiceOptionsDangerousGoodsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeclaredValueNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentServiceOptionsDeclaredValueNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentPickupRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentPickupRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRequestRequesterNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRequestRequesterNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PickupRequestPOMNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PickupRequestPOMNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipPOMPickupNotificationsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipPOMPickupNotificationsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipPickupNotificationsEMailNotificationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipPickupNotificationsEMailNotificationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentDocumentsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentDocumentsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DocumentsImageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DocumentsImageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ImageTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ImageTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ImageFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ImageFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ImagePrintFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ImagePrintFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ImagePrintSizeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ImagePrintSizeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DocumentsPackingListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DocumentsPackingListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackingListShipFromNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackingListShipFromNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackingListShipToNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackingListShipToNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackingListReferenceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackingListReferenceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackingListHandlingUnitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackingListHandlingUnitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitCommodityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitCommodityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\HandlingUnitUnitOfMeasurementNormalizer::class => new \ShipStream\Ups\Api\Normalizer\HandlingUnitUnitOfMeasurementNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentHandlingUnitsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipResponseResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipResponseResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FreightShipResponseShipmentResultsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FreightShipResponseShipmentResultsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsFreightDensityRateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsFreightDensityRateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsTotalShipmentChargeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsTotalShipmentChargeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsBillableShipmentWeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsBillableShipmentWeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsDocumentsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsDocumentsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DocumentsFormsNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DocumentsFormsNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FormsTypeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FormsTypeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\FormsFormatNormalizer::class => new \ShipStream\Ups\Api\Normalizer\FormsFormatNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentResultsTimeInTransitNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentResultsTimeInTransitNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TimeInTransitRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TimeInTransitRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TimeInTransitResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TimeInTransitResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ValidationListNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ValidationListNormalizer(),
            \ShipStream\Ups\Api\Normalizer\EmsResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\EmsResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\CandidateAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\CandidateAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServicesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServicesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AccessPointInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AccessPointInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ActivityNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ActivityNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\AlternateTrackingNumberNormalizer::class => new \ShipStream\Ups\Api\Normalizer\AlternateTrackingNumberNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryDateNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryDateNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DeliveryTimeNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DeliveryTimeNormalizer(),
            \ShipStream\Ups\Api\Normalizer\InquireNumbersNormalizer::class => new \ShipStream\Ups\Api\Normalizer\InquireNumbersNormalizer(),
            \ShipStream\Ups\Api\Normalizer\LocationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\LocationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\MilestonesNormalizer::class => new \ShipStream\Ups\Api\Normalizer\MilestonesNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PackageAddressNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PackageAddressNormalizer(),
            \ShipStream\Ups\Api\Normalizer\PaymentInformationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\PaymentInformationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ServiceNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ServiceNormalizer(),
            \ShipStream\Ups\Api\Normalizer\ShipmentNormalizer::class => new \ShipStream\Ups\Api\Normalizer\ShipmentNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SignatureNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SignatureNormalizer(),
            \ShipStream\Ups\Api\Normalizer\StatusNormalizer::class => new \ShipStream\Ups\Api\Normalizer\StatusNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SubMilestoneNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SubMilestoneNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TrackApiResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TrackApiResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TrackResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TrackResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\WarningNormalizer::class => new \ShipStream\Ups\Api\Normalizer\WarningNormalizer(),
            \ShipStream\Ups\Api\Normalizer\WeightNormalizer::class => new \ShipStream\Ups\Api\Normalizer\WeightNormalizer(),
            \ShipStream\Ups\Api\Normalizer\DestinationNormalizer::class => new \ShipStream\Ups\Api\Normalizer\DestinationNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TrackSubsServiceRequestNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TrackSubsServiceRequestNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TrackSubsServiceResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TrackSubsServiceResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\TrackSubsServiceErrorResponseNormalizer::class => new \ShipStream\Ups\Api\Normalizer\TrackSubsServiceErrorResponseNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SecurityV1OauthTokenPostBodyNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SecurityV1OauthTokenPostBodyNormalizer(),
            \ShipStream\Ups\Api\Normalizer\SecurityV1OauthRefreshPostBodyNormalizer::class => new \ShipStream\Ups\Api\Normalizer\SecurityV1OauthRefreshPostBodyNormalizer(),
            \ShipStream\Ups\Api\Runtime\Normalizer\ReferenceNormalizer::class => new \ShipStream\Ups\Api\Runtime\Normalizer\ReferenceNormalizer(),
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