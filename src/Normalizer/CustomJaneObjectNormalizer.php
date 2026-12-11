<?php

namespace ShipStream\Ups\Normalizer;

use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

use ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponse;
use ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponsePackageResults;
use ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponseResponse;
use ShipStream\Ups\Api\Model\AccessPointInformationBusinessClassificationList;
use ShipStream\Ups\Api\Model\AccessPointInformationPrivateNetworkList;
use ShipStream\Ups\Api\Model\AlertDetailElementLevelInformation;
use ShipStream\Ups\Api\Model\CandidateAddressKeyFormat;
use ShipStream\Ups\Api\Model\ChemicalReferenceDataResponse;
use ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseChemicalData;
use ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseResponse;
use ShipStream\Ups\Api\Model\DeleteResponseResponse;
use ShipStream\Ups\Api\Model\DeliveryLocationAddressArtifactFormat;
use ShipStream\Ups\Api\Model\DropLocationAdditionalComments;
use ShipStream\Ups\Api\Model\DropLocationLocationAttribute;
use ShipStream\Ups\Api\Model\DropLocationOperatingHours;
use ShipStream\Ups\Api\Model\DropLocationServiceOfferingList;
use ShipStream\Ups\Api\Model\DropOffFacilitiesAddress;
use ShipStream\Ups\Api\Model\ExceptionUpdatedAddress;
use ShipStream\Ups\Api\Model\FreightRateResponse;
use ShipStream\Ups\Api\Model\FreightRateResponseResponse;
use ShipStream\Ups\Api\Model\FreightShipResponseShipmentResults;
use ShipStream\Ups\Api\Model\LabelRecoveryResponse;
use ShipStream\Ups\Api\Model\LandedCostResponseShipment;
use ShipStream\Ups\Api\Model\LocatorResponseSearchResults;
use ShipStream\Ups\Api\Model\ManifestPackage;
use ShipStream\Ups\Api\Model\OperatingHoursStandardHours;
use ShipStream\Ups\Api\Model\OptionCodeTransportationPickUpSchedule;
use ShipStream\Ups\Api\Model\PickupGetPoliticalDivision1ListResponse;
use ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesResponseServiceCenterLocation;
use ShipStream\Ups\Api\Model\PickupPendingStatusResponse;
use ShipStream\Ups\Api\Model\PickupRateResponseRateResult;
use ShipStream\Ups\Api\Model\PickupRateResponseResponse;
use ShipStream\Ups\Api\Model\PreNotificationResponseResponse;
use ShipStream\Ups\Api\Model\PushToImageRepositoryResponseResponse;
use ShipStream\Ups\Api\Model\QuantumViewEventsSubscriptionEvents;
use ShipStream\Ups\Api\Model\QuantumViewResponseQuantumViewEvents;
use ShipStream\Ups\Api\Model\QuantumViewResponseResponse;
use ShipStream\Ups\Api\Model\RatedPackageNegotiatedCharges;
use ShipStream\Ups\Api\Model\RatedShipmentNegotiatedRateCharges;
use ShipStream\Ups\Api\Model\RatedShipmentRatedPackage;
use ShipStream\Ups\Api\Model\RateResponse;
use ShipStream\Ups\Api\Model\RateResponseRatedShipment;
use ShipStream\Ups\Api\Model\RateResponseResponse;
use ShipStream\Ups\Api\Model\ResponseError;
use ShipStream\Ups\Api\Model\SearchResultsDropLocation;
use ShipStream\Ups\Api\Model\ServiceCenterLocationDropOffFacilities;
use ShipStream\Ups\Api\Model\ShipmentResponseResponse;
use ShipStream\Ups\Api\Model\ShipmentResponseShipmentResults;
use ShipStream\Ups\Api\Model\ShipmentResultsDocuments;
use ShipStream\Ups\Api\Model\StandardHoursDayOfWeek;
use ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile;
use ShipStream\Ups\Api\Model\SubscriptionFileDelivery;
use ShipStream\Ups\Api\Model\SubscriptionFileException;
use ShipStream\Ups\Api\Model\SubscriptionFileGeneric;
use ShipStream\Ups\Api\Model\SubscriptionFileManifest;
use ShipStream\Ups\Api\Model\SubscriptionFileOrigin;
use ShipStream\Ups\Api\Model\UploadResponseFormsHistoryDocumentID;
use ShipStream\Ups\Api\Model\UploadResponseResponse;
use ShipStream\Ups\Api\Model\XAVResponse;
use ShipStream\Ups\Api\Model\XAVResponseCandidate;
use ShipStream\Ups\Api\Normalizer\JaneObjectNormalizer;

class CustomJaneObjectNormalizer extends JaneObjectNormalizer
{
    /**
     * @var array<class-string, class-string> model class => normalizer class replacing the generated one
     */
    protected array $customNormalizers = [];

    /**
     * @var array<class-string, object>
     */
    private array $customNormalizerInstances = [];

    public function __construct()
    {
        $this->customNormalizers[ResponseError::class] = ResponseErrorNormalizer::class;
        // AddressValidation
        $this->customNormalizers[CandidateAddressKeyFormat::class] = AddressValidation\CandidateAddressKeyFormatNormalizer::class;
        $this->customNormalizers[XAVResponse::class] = AddressValidation\XAVResponseNormalizer::class;
        $this->customNormalizers[XAVResponseCandidate::class] = AddressValidation\XAVResponseCandidateNormalizer::class;
        // DangerousGoods
        $this->customNormalizers[AcceptanceAuditPreCheckResponse::class] = DangerousGoods\AcceptanceAuditPreCheckResponseNormalizer::class;
        $this->customNormalizers[AcceptanceAuditPreCheckResponsePackageResults::class] = DangerousGoods\AcceptanceAuditPreCheckResponsePackageResultsNormalizer::class;
        $this->customNormalizers[AcceptanceAuditPreCheckResponseResponse::class] = DangerousGoods\AcceptanceAuditPreCheckResponseResponseNormalizer::class;
        $this->customNormalizers[ChemicalReferenceDataResponse::class] = DangerousGoods\ChemicalReferenceDataResponseNormalizer::class;
        $this->customNormalizers[ChemicalReferenceDataResponseChemicalData::class] = DangerousGoods\ChemicalReferenceDataResponseChemicalDataNormalizer::class;
        $this->customNormalizers[ChemicalReferenceDataResponseResponse::class] = DangerousGoods\ChemicalReferenceDataResponseResponseNormalizer::class;
        // LandedCost
        $this->customNormalizers[LandedCostResponseShipment::class] = LandedCost\LandedCostResponseShipmentNormalizer::class;
        // Locator
        $this->customNormalizers[AccessPointInformationBusinessClassificationList::class] = Locator\AccessPointInformationBusinessClassificationListNormalizer::class;
        $this->customNormalizers[AccessPointInformationPrivateNetworkList::class] = Locator\AccessPointInformationPrivateNetworkListNormalizer::class;
        $this->customNormalizers[DropLocationAdditionalComments::class] = Locator\DropLocationAdditionalCommentsNormalizer::class;
        $this->customNormalizers[DropLocationLocationAttribute::class] = Locator\DropLocationLocationAttributeNormalizer::class;
        $this->customNormalizers[DropLocationOperatingHours::class] = Locator\DropLocationOperatingHoursNormalizer::class;
        $this->customNormalizers[DropLocationServiceOfferingList::class] = Locator\DropLocationServiceOfferingListNormalizer::class;
        $this->customNormalizers[LocatorResponseSearchResults::class] = Locator\LocatorResponseSearchResultsNormalizer::class;
        $this->customNormalizers[OptionCodeTransportationPickUpSchedule::class] = Locator\OptionCodeTransportationPickUpScheduleNormalizer::class;
        $this->customNormalizers[OperatingHoursStandardHours::class] = Locator\OperatingHoursStandardHoursNormalizer::class;
        $this->customNormalizers[SearchResultsDropLocation::class] = Locator\SearchResultsDropLocationNormalizer::class;
        $this->customNormalizers[StandardHoursDayOfWeek::class] = Locator\StandardHoursDayOfWeekNormalizer::class;
        // Paperless
        $this->customNormalizers[DeleteResponseResponse::class] = Paperless\DeleteResponseResponseNormalizer::class;
        $this->customNormalizers[PushToImageRepositoryResponseResponse::class] = Paperless\PushToImageRepositoryResponseResponseNormalizer::class;
        $this->customNormalizers[UploadResponseResponse::class] = Paperless\UploadResponseResponseNormalizer::class;
        $this->customNormalizers[UploadResponseFormsHistoryDocumentID::class] = Paperless\UploadResponseFormsHistoryDocumentIDNormalizer::class;
        // Pickup
        $this->customNormalizers[DropOffFacilitiesAddress::class] = Pickup\DropOffFacilitiesAddressNormalizer::class;
        $this->customNormalizers[PickupGetPoliticalDivision1ListResponse::class] = Pickup\PickupGetPoliticalDivision1ListResponseNormalizer::class;
        $this->customNormalizers[PickupGetServiceCenterFacilitiesResponseServiceCenterLocation::class] = Pickup\PickupGetServiceCenterFacilitiesResponseServiceCenterLocationNormalizer::class;
        $this->customNormalizers[PickupPendingStatusResponse::class] = Pickup\PickupPendingStatusResponseNormalizer::class;
        $this->customNormalizers[PickupRateResponseRateResult::class] = Pickup\PickupRateResponseRateResultNormalizer::class;
        $this->customNormalizers[ServiceCenterLocationDropOffFacilities::class] = Pickup\ServiceCenterLocationDropOffFacilitiesNormalizer::class;
        $this->customNormalizers[PickupRateResponseResponse::class] = Pickup\PickupRateResponseResponseNormalizer::class;
        // PreNotification
        $this->customNormalizers[PreNotificationResponseResponse::class] = PreNotification\PreNotificationResponseResponseNormalizer::class;
        // QuantumView
        $this->customNormalizers[DeliveryLocationAddressArtifactFormat::class] = QuantumView\DeliveryLocationAddressArtifactFormatNormalizer::class;
        $this->customNormalizers[ExceptionUpdatedAddress::class] = QuantumView\ExceptionUpdatedAddressNormalizer::class;
        $this->customNormalizers[ManifestPackage::class] = QuantumView\ManifestPackageNormalizer::class;
        $this->customNormalizers[QuantumViewEventsSubscriptionEvents::class] = QuantumView\QuantumViewEventsSubscriptionEventsNormalizer::class;
        $this->customNormalizers[QuantumViewResponseResponse::class] = QuantumView\QuantumViewResponseResponseNormalizer::class;
        $this->customNormalizers[QuantumViewResponseQuantumViewEvents::class] = QuantumView\QuantumViewResponseQuantumViewEventsNormalizer::class;
        $this->customNormalizers[SubscriptionEventsSubscriptionFile::class] = QuantumView\SubscriptionEventsSubscriptionFileNormalizer::class;
        $this->customNormalizers[SubscriptionFileDelivery::class] = QuantumView\SubscriptionFileDeliveryNormalizer::class;
        $this->customNormalizers[SubscriptionFileException::class] = QuantumView\SubscriptionFileExceptionNormalizer::class;
        $this->customNormalizers[SubscriptionFileGeneric::class] = QuantumView\SubscriptionFileGenericNormalizer::class;
        $this->customNormalizers[SubscriptionFileManifest::class] = QuantumView\SubscriptionFileManifestNormalizer::class;
        $this->customNormalizers[SubscriptionFileOrigin::class] = QuantumView\SubscriptionFileOriginNormalizer::class;
        // Rating
        $this->customNormalizers[AlertDetailElementLevelInformation::class] = Rating\AlertDetailElementLevelInformationNormalizer::class;
        $this->customNormalizers[RatedPackageNegotiatedCharges::class] = Rating\RatedPackageNegotiatedChargesNormalizer::class;
        $this->customNormalizers[RatedShipmentNegotiatedRateCharges::class] = Rating\RatedShipmentNegotiatedRateChargesNormalizer::class;
        $this->customNormalizers[RatedShipmentRatedPackage::class] = Rating\RatedShipmentRatedPackageNormalizer::class;
        $this->customNormalizers[RateResponse::class] = Rating\RateResponseNormalizer::class;
        $this->customNormalizers[RateResponseRatedShipment::class] = Rating\RateResponseRatedShipmentNormalizer::class;
        $this->customNormalizers[RateResponseResponse::class] = Rating\RateResponseResponseNormalizer::class;
        // Shipping
        $this->customNormalizers[LabelRecoveryResponse::class] = Shipping\LabelRecoveryResponseNormalizer::class;
        $this->customNormalizers[ShipmentResponseResponse::class] = Shipping\ShipmentResponseResponseNormalizer::class;
        $this->customNormalizers[ShipmentResponseShipmentResults::class] = Shipping\ShipmentResponseShipmentResultsNormalizer::class;
        // TForceFreightRating
        $this->customNormalizers[FreightRateResponse::class] = TForceFreightRating\FreightRateResponseNormalizer::class;
        $this->customNormalizers[FreightRateResponseResponse::class] = TForceFreightRating\FreightRateResponseResponseNormalizer::class;
        // TForceFreightShipping
        $this->customNormalizers[FreightShipResponseShipmentResults::class] = TForceFreightShipping\FreightShipResponseShipmentResultsNormalizer::class;
        $this->customNormalizers[ShipmentResultsDocuments::class] = TForceFreightShipping\ShipmentResultsDocumentsNormalizer::class;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = is_object($data) ? $this->customNormalizers[get_class($data)] ?? null : null;
        if ($normalizerClass !== null) {
            return $this->getCustomNormalizer($normalizerClass)->normalize($data, $format, $context);
        }
        return parent::normalize($data, $format, $context);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->customNormalizers[$type] ?? null;
        if ($denormalizerClass !== null) {
            return $this->getCustomNormalizer($denormalizerClass)->denormalize($data, $type, $format, $context);
        }
        return parent::denormalize($data, $type, $format, $context);
    }

    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        parent::setNormalizer($normalizer);
        $this->customNormalizerInstances = [];
    }

    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        parent::setDenormalizer($denormalizer);
        $this->customNormalizerInstances = [];
    }

    /**
     * The generated normalizer only instantiates the generated normalizer classes, so the overrides are built here.
     */
    private function getCustomNormalizer(string $normalizerClass): object
    {
        if ( ! isset($this->customNormalizerInstances[$normalizerClass])) {
            $normalizer = new $normalizerClass();
            if ($normalizer instanceof NormalizerAwareInterface) {
                $normalizer->setNormalizer($this->normalizer);
            }
            if ($normalizer instanceof DenormalizerAwareInterface) {
                $normalizer->setDenormalizer($this->denormalizer);
            }
            $this->customNormalizerInstances[$normalizerClass] = $normalizer;
        }
        return $this->customNormalizerInstances[$normalizerClass];
    }
}
