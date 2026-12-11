<?php

namespace ShipStream\Ups\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use ShipStream\Ups\Api\Runtime\Normalizer\CheckArray;
use ShipStream\Ups\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SubscriptionFileManifestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\SubscriptionFileManifest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\SubscriptionFileManifest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\SubscriptionFileManifest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Shipper', $data)) {
            $object->shipper = $this->denormalizer->denormalize($data['Shipper'], \ShipStream\Ups\Api\Model\ManifestShipper::class, 'json', $context);
            unset($data['Shipper']);
        }
        if (\array_key_exists('ShipTo', $data)) {
            $object->shipTo = $this->denormalizer->denormalize($data['ShipTo'], \ShipStream\Ups\Api\Model\ManifestShipTo::class, 'json', $context);
            unset($data['ShipTo']);
        }
        if (\array_key_exists('ReferenceNumber', $data)) {
            $values = [];
            foreach ($data['ReferenceNumber'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ManifestReferenceNumber::class, 'json', $context);
            }
            $object->referenceNumber = $values;
            unset($data['ReferenceNumber']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\ManifestService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('PickupDate', $data)) {
            $object->pickupDate = $data['PickupDate'];
            unset($data['PickupDate']);
        }
        if (\array_key_exists('ScheduledDeliveryDate', $data)) {
            $object->scheduledDeliveryDate = $data['ScheduledDeliveryDate'];
            unset($data['ScheduledDeliveryDate']);
        }
        if (\array_key_exists('ScheduledDeliveryTime', $data)) {
            $object->scheduledDeliveryTime = $data['ScheduledDeliveryTime'];
            unset($data['ScheduledDeliveryTime']);
        }
        if (\array_key_exists('DocumentsOnly', $data)) {
            $object->documentsOnly = $data['DocumentsOnly'];
            unset($data['DocumentsOnly']);
        }
        if (\array_key_exists('Package', $data)) {
            $values_1 = [];
            foreach ($data['Package'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ManifestPackage::class, 'json', $context);
            }
            $object->package = $values_1;
            unset($data['Package']);
        }
        if (\array_key_exists('ShipmentServiceOptions', $data)) {
            $object->shipmentServiceOptions = $this->denormalizer->denormalize($data['ShipmentServiceOptions'], \ShipStream\Ups\Api\Model\ManifestShipmentServiceOptions::class, 'json', $context);
            unset($data['ShipmentServiceOptions']);
        }
        if (\array_key_exists('ManufactureCountry', $data)) {
            $object->manufactureCountry = $data['ManufactureCountry'];
            unset($data['ManufactureCountry']);
        }
        if (\array_key_exists('HarmonizedCode', $data)) {
            $object->harmonizedCode = $data['HarmonizedCode'];
            unset($data['HarmonizedCode']);
        }
        if (\array_key_exists('CustomsValue', $data)) {
            $object->customsValue = $this->denormalizer->denormalize($data['CustomsValue'], \ShipStream\Ups\Api\Model\ManifestCustomsValue::class, 'json', $context);
            unset($data['CustomsValue']);
        }
        if (\array_key_exists('SpecialInstructions', $data)) {
            $object->specialInstructions = $data['SpecialInstructions'];
            unset($data['SpecialInstructions']);
        }
        if (\array_key_exists('ShipmentChargeType', $data)) {
            $object->shipmentChargeType = $data['ShipmentChargeType'];
            unset($data['ShipmentChargeType']);
        }
        if (\array_key_exists('BillToAccount', $data)) {
            $object->billToAccount = $this->denormalizer->denormalize($data['BillToAccount'], \ShipStream\Ups\Api\Model\ManifestBillToAccount::class, 'json', $context);
            unset($data['BillToAccount']);
        }
        if (\array_key_exists('ConsigneeBillIndicator', $data)) {
            $object->consigneeBillIndicator = $data['ConsigneeBillIndicator'];
            unset($data['ConsigneeBillIndicator']);
        }
        if (\array_key_exists('CollectBillIndicator', $data)) {
            $object->collectBillIndicator = $data['CollectBillIndicator'];
            unset($data['CollectBillIndicator']);
        }
        if (\array_key_exists('LocationAssured', $data)) {
            $object->locationAssured = $data['LocationAssured'];
            unset($data['LocationAssured']);
        }
        if (\array_key_exists('ImportControl', $data)) {
            $object->importControl = $data['ImportControl'];
            unset($data['ImportControl']);
        }
        if (\array_key_exists('LabelDeliveryMethod', $data)) {
            $object->labelDeliveryMethod = $data['LabelDeliveryMethod'];
            unset($data['LabelDeliveryMethod']);
        }
        if (\array_key_exists('CommercialInvoiceRemoval', $data)) {
            $object->commercialInvoiceRemoval = $data['CommercialInvoiceRemoval'];
            unset($data['CommercialInvoiceRemoval']);
        }
        if (\array_key_exists('PostalServiceTrackingID', $data)) {
            $object->postalServiceTrackingID = $data['PostalServiceTrackingID'];
            unset($data['PostalServiceTrackingID']);
        }
        if (\array_key_exists('ReturnsFlexibleAccess', $data)) {
            $object->returnsFlexibleAccess = $data['ReturnsFlexibleAccess'];
            unset($data['ReturnsFlexibleAccess']);
        }
        if (\array_key_exists('UPScarbonneutral', $data)) {
            $object->uPScarbonneutral = $data['UPScarbonneutral'];
            unset($data['UPScarbonneutral']);
        }
        if (\array_key_exists('Product', $data)) {
            $object->product = $data['Product'];
            unset($data['Product']);
        }
        if (\array_key_exists('UPSReturnsExchange', $data)) {
            $object->uPSReturnsExchange = $data['UPSReturnsExchange'];
            unset($data['UPSReturnsExchange']);
        }
        if (\array_key_exists('LiftGateOnDelivery', $data)) {
            $object->liftGateOnDelivery = $data['LiftGateOnDelivery'];
            unset($data['LiftGateOnDelivery']);
        }
        if (\array_key_exists('LiftGateOnPickUp', $data)) {
            $object->liftGateOnPickUp = $data['LiftGateOnPickUp'];
            unset($data['LiftGateOnPickUp']);
        }
        if (\array_key_exists('PickupPreference', $data)) {
            $object->pickupPreference = $data['PickupPreference'];
            unset($data['PickupPreference']);
        }
        if (\array_key_exists('DeliveryPreference', $data)) {
            $object->deliveryPreference = $data['DeliveryPreference'];
            unset($data['DeliveryPreference']);
        }
        if (\array_key_exists('HoldForPickupAtUPSAccessPoint', $data)) {
            $object->holdForPickupAtUPSAccessPoint = $data['HoldForPickupAtUPSAccessPoint'];
            unset($data['HoldForPickupAtUPSAccessPoint']);
        }
        if (\array_key_exists('UAPAddress', $data)) {
            $object->uAPAddress = $this->denormalizer->denormalize($data['UAPAddress'], \ShipStream\Ups\Api\Model\ManifestUAPAddress::class, 'json', $context);
            unset($data['UAPAddress']);
        }
        if (\array_key_exists('DeliverToAddresseeOnlyIndicator', $data)) {
            $object->deliverToAddresseeOnlyIndicator = $data['DeliverToAddresseeOnlyIndicator'];
            unset($data['DeliverToAddresseeOnlyIndicator']);
        }
        if (\array_key_exists('UPSAccessPointCODIndicator', $data)) {
            $object->uPSAccessPointCODIndicator = $data['UPSAccessPointCODIndicator'];
            unset($data['UPSAccessPointCODIndicator']);
        }
        if (\array_key_exists('ClinicalTrialIndicator', $data)) {
            $object->clinicalTrialIndicator = $data['ClinicalTrialIndicator'];
            unset($data['ClinicalTrialIndicator']);
        }
        if (\array_key_exists('ClinicalTrialIndicationNumber', $data)) {
            $object->clinicalTrialIndicationNumber = $data['ClinicalTrialIndicationNumber'];
            unset($data['ClinicalTrialIndicationNumber']);
        }
        if (\array_key_exists('CategoryAHazardousIndicator', $data)) {
            $object->categoryAHazardousIndicator = $data['CategoryAHazardousIndicator'];
            unset($data['CategoryAHazardousIndicator']);
        }
        if (\array_key_exists('DirectDeliveryIndicator', $data)) {
            $object->directDeliveryIndicator = $data['DirectDeliveryIndicator'];
            unset($data['DirectDeliveryIndicator']);
        }
        if (\array_key_exists('PackageReleaseCodeIndicator', $data)) {
            $object->packageReleaseCodeIndicator = $data['PackageReleaseCodeIndicator'];
            unset($data['PackageReleaseCodeIndicator']);
        }
        if (\array_key_exists('ProactiveResponseIndicator', $data)) {
            $object->proactiveResponseIndicator = $data['ProactiveResponseIndicator'];
            unset($data['ProactiveResponseIndicator']);
        }
        if (\array_key_exists('WhiteGloveDeliveryIndicator', $data)) {
            $object->whiteGloveDeliveryIndicator = $data['WhiteGloveDeliveryIndicator'];
            unset($data['WhiteGloveDeliveryIndicator']);
        }
        if (\array_key_exists('RoomOfChoiceIndicator', $data)) {
            $object->roomOfChoiceIndicator = $data['RoomOfChoiceIndicator'];
            unset($data['RoomOfChoiceIndicator']);
        }
        if (\array_key_exists('InstallationDeliveryIndicator', $data)) {
            $object->installationDeliveryIndicator = $data['InstallationDeliveryIndicator'];
            unset($data['InstallationDeliveryIndicator']);
        }
        if (\array_key_exists('ItemDisposalIndicator', $data)) {
            $object->itemDisposalIndicator = $data['ItemDisposalIndicator'];
            unset($data['ItemDisposalIndicator']);
        }
        if (\array_key_exists('LeadShipmentTrackingNumber', $data)) {
            $object->leadShipmentTrackingNumber = $data['LeadShipmentTrackingNumber'];
            unset($data['LeadShipmentTrackingNumber']);
        }
        if (\array_key_exists('SaturdayNonPremiumCommercialDeliveryIndicator', $data)) {
            $object->saturdayNonPremiumCommercialDeliveryIndicator = $data['SaturdayNonPremiumCommercialDeliveryIndicator'];
            unset($data['SaturdayNonPremiumCommercialDeliveryIndicator']);
        }
        if (\array_key_exists('SundayNonPremiumCommercialDeliveryIndicator', $data)) {
            $object->sundayNonPremiumCommercialDeliveryIndicator = $data['SundayNonPremiumCommercialDeliveryIndicator'];
            unset($data['SundayNonPremiumCommercialDeliveryIndicator']);
        }
        if (\array_key_exists('UPSPremierAccessorialIndicator', $data)) {
            $object->uPSPremierAccessorialIndicator = $data['UPSPremierAccessorialIndicator'];
            unset($data['UPSPremierAccessorialIndicator']);
        }
        if (\array_key_exists('UPSPremierCategoryCode', $data)) {
            $object->uPSPremierCategoryCode = $data['UPSPremierCategoryCode'];
            unset($data['UPSPremierCategoryCode']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $normalized = $data->shipper === null ? null : $this->normalizer->normalize($data->shipper, 'json', $context);
        $dataArray['Shipper'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->shipTo === null ? null : $this->normalizer->normalize($data->shipTo, 'json', $context);
        $dataArray['ShipTo'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $values = [];
            foreach ($data->referenceNumber as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['ReferenceNumber'] = $values;
        }
        if (array_key_exists('service', get_object_vars($data)) && null !== ($data->service ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->service, 'json', $context);
            $dataArray['Service'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('pickupDate', get_object_vars($data)) && null !== ($data->pickupDate ?? null)) {
            $dataArray['PickupDate'] = $data->pickupDate;
        }
        if (array_key_exists('scheduledDeliveryDate', get_object_vars($data)) && null !== ($data->scheduledDeliveryDate ?? null)) {
            $dataArray['ScheduledDeliveryDate'] = $data->scheduledDeliveryDate;
        }
        if (array_key_exists('scheduledDeliveryTime', get_object_vars($data)) && null !== ($data->scheduledDeliveryTime ?? null)) {
            $dataArray['ScheduledDeliveryTime'] = $data->scheduledDeliveryTime;
        }
        if (array_key_exists('documentsOnly', get_object_vars($data)) && null !== ($data->documentsOnly ?? null)) {
            $dataArray['DocumentsOnly'] = $data->documentsOnly;
        }
        if (array_key_exists('package', get_object_vars($data)) && null !== ($data->package ?? null)) {
            $values_1 = [];
            foreach ($data->package as $value_1) {
                $normalized_4 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['Package'] = $values_1;
        }
        if (array_key_exists('shipmentServiceOptions', get_object_vars($data)) && null !== ($data->shipmentServiceOptions ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->shipmentServiceOptions, 'json', $context);
            $dataArray['ShipmentServiceOptions'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('manufactureCountry', get_object_vars($data)) && null !== ($data->manufactureCountry ?? null)) {
            $dataArray['ManufactureCountry'] = $data->manufactureCountry;
        }
        if (array_key_exists('harmonizedCode', get_object_vars($data)) && null !== ($data->harmonizedCode ?? null)) {
            $dataArray['HarmonizedCode'] = $data->harmonizedCode;
        }
        if (array_key_exists('customsValue', get_object_vars($data)) && null !== ($data->customsValue ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->customsValue, 'json', $context);
            $dataArray['CustomsValue'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('specialInstructions', get_object_vars($data)) && null !== ($data->specialInstructions ?? null)) {
            $dataArray['SpecialInstructions'] = $data->specialInstructions;
        }
        if (array_key_exists('shipmentChargeType', get_object_vars($data)) && null !== ($data->shipmentChargeType ?? null)) {
            $dataArray['ShipmentChargeType'] = $data->shipmentChargeType;
        }
        if (array_key_exists('billToAccount', get_object_vars($data)) && null !== ($data->billToAccount ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->billToAccount, 'json', $context);
            $dataArray['BillToAccount'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        $dataArray['ConsigneeBillIndicator'] = $data->consigneeBillIndicator;
        $dataArray['CollectBillIndicator'] = $data->collectBillIndicator;
        if (array_key_exists('locationAssured', get_object_vars($data)) && null !== ($data->locationAssured ?? null)) {
            $dataArray['LocationAssured'] = $data->locationAssured;
        }
        if (array_key_exists('importControl', get_object_vars($data)) && null !== ($data->importControl ?? null)) {
            $dataArray['ImportControl'] = $data->importControl;
        }
        if (array_key_exists('labelDeliveryMethod', get_object_vars($data)) && null !== ($data->labelDeliveryMethod ?? null)) {
            $dataArray['LabelDeliveryMethod'] = $data->labelDeliveryMethod;
        }
        if (array_key_exists('commercialInvoiceRemoval', get_object_vars($data)) && null !== ($data->commercialInvoiceRemoval ?? null)) {
            $dataArray['CommercialInvoiceRemoval'] = $data->commercialInvoiceRemoval;
        }
        if (array_key_exists('postalServiceTrackingID', get_object_vars($data)) && null !== ($data->postalServiceTrackingID ?? null)) {
            $dataArray['PostalServiceTrackingID'] = $data->postalServiceTrackingID;
        }
        if (array_key_exists('returnsFlexibleAccess', get_object_vars($data)) && null !== ($data->returnsFlexibleAccess ?? null)) {
            $dataArray['ReturnsFlexibleAccess'] = $data->returnsFlexibleAccess;
        }
        if (array_key_exists('uPScarbonneutral', get_object_vars($data)) && null !== ($data->uPScarbonneutral ?? null)) {
            $dataArray['UPScarbonneutral'] = $data->uPScarbonneutral;
        }
        if (array_key_exists('product', get_object_vars($data)) && null !== ($data->product ?? null)) {
            $dataArray['Product'] = $data->product;
        }
        if (array_key_exists('uPSReturnsExchange', get_object_vars($data)) && null !== ($data->uPSReturnsExchange ?? null)) {
            $dataArray['UPSReturnsExchange'] = $data->uPSReturnsExchange;
        }
        if (array_key_exists('liftGateOnDelivery', get_object_vars($data)) && null !== ($data->liftGateOnDelivery ?? null)) {
            $dataArray['LiftGateOnDelivery'] = $data->liftGateOnDelivery;
        }
        if (array_key_exists('liftGateOnPickUp', get_object_vars($data)) && null !== ($data->liftGateOnPickUp ?? null)) {
            $dataArray['LiftGateOnPickUp'] = $data->liftGateOnPickUp;
        }
        if (array_key_exists('pickupPreference', get_object_vars($data)) && null !== ($data->pickupPreference ?? null)) {
            $dataArray['PickupPreference'] = $data->pickupPreference;
        }
        if (array_key_exists('deliveryPreference', get_object_vars($data)) && null !== ($data->deliveryPreference ?? null)) {
            $dataArray['DeliveryPreference'] = $data->deliveryPreference;
        }
        if (array_key_exists('holdForPickupAtUPSAccessPoint', get_object_vars($data)) && null !== ($data->holdForPickupAtUPSAccessPoint ?? null)) {
            $dataArray['HoldForPickupAtUPSAccessPoint'] = $data->holdForPickupAtUPSAccessPoint;
        }
        if (array_key_exists('uAPAddress', get_object_vars($data)) && null !== ($data->uAPAddress ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->uAPAddress, 'json', $context);
            $dataArray['UAPAddress'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('deliverToAddresseeOnlyIndicator', get_object_vars($data)) && null !== ($data->deliverToAddresseeOnlyIndicator ?? null)) {
            $dataArray['DeliverToAddresseeOnlyIndicator'] = $data->deliverToAddresseeOnlyIndicator;
        }
        if (array_key_exists('uPSAccessPointCODIndicator', get_object_vars($data)) && null !== ($data->uPSAccessPointCODIndicator ?? null)) {
            $dataArray['UPSAccessPointCODIndicator'] = $data->uPSAccessPointCODIndicator;
        }
        if (array_key_exists('clinicalTrialIndicator', get_object_vars($data)) && null !== ($data->clinicalTrialIndicator ?? null)) {
            $dataArray['ClinicalTrialIndicator'] = $data->clinicalTrialIndicator;
        }
        if (array_key_exists('clinicalTrialIndicationNumber', get_object_vars($data)) && null !== ($data->clinicalTrialIndicationNumber ?? null)) {
            $dataArray['ClinicalTrialIndicationNumber'] = $data->clinicalTrialIndicationNumber;
        }
        if (array_key_exists('categoryAHazardousIndicator', get_object_vars($data)) && null !== ($data->categoryAHazardousIndicator ?? null)) {
            $dataArray['CategoryAHazardousIndicator'] = $data->categoryAHazardousIndicator;
        }
        if (array_key_exists('directDeliveryIndicator', get_object_vars($data)) && null !== ($data->directDeliveryIndicator ?? null)) {
            $dataArray['DirectDeliveryIndicator'] = $data->directDeliveryIndicator;
        }
        if (array_key_exists('packageReleaseCodeIndicator', get_object_vars($data)) && null !== ($data->packageReleaseCodeIndicator ?? null)) {
            $dataArray['PackageReleaseCodeIndicator'] = $data->packageReleaseCodeIndicator;
        }
        if (array_key_exists('proactiveResponseIndicator', get_object_vars($data)) && null !== ($data->proactiveResponseIndicator ?? null)) {
            $dataArray['ProactiveResponseIndicator'] = $data->proactiveResponseIndicator;
        }
        if (array_key_exists('whiteGloveDeliveryIndicator', get_object_vars($data)) && null !== ($data->whiteGloveDeliveryIndicator ?? null)) {
            $dataArray['WhiteGloveDeliveryIndicator'] = $data->whiteGloveDeliveryIndicator;
        }
        if (array_key_exists('roomOfChoiceIndicator', get_object_vars($data)) && null !== ($data->roomOfChoiceIndicator ?? null)) {
            $dataArray['RoomOfChoiceIndicator'] = $data->roomOfChoiceIndicator;
        }
        if (array_key_exists('installationDeliveryIndicator', get_object_vars($data)) && null !== ($data->installationDeliveryIndicator ?? null)) {
            $dataArray['InstallationDeliveryIndicator'] = $data->installationDeliveryIndicator;
        }
        if (array_key_exists('itemDisposalIndicator', get_object_vars($data)) && null !== ($data->itemDisposalIndicator ?? null)) {
            $dataArray['ItemDisposalIndicator'] = $data->itemDisposalIndicator;
        }
        if (array_key_exists('leadShipmentTrackingNumber', get_object_vars($data)) && null !== ($data->leadShipmentTrackingNumber ?? null)) {
            $dataArray['LeadShipmentTrackingNumber'] = $data->leadShipmentTrackingNumber;
        }
        if (array_key_exists('saturdayNonPremiumCommercialDeliveryIndicator', get_object_vars($data)) && null !== ($data->saturdayNonPremiumCommercialDeliveryIndicator ?? null)) {
            $dataArray['SaturdayNonPremiumCommercialDeliveryIndicator'] = $data->saturdayNonPremiumCommercialDeliveryIndicator;
        }
        if (array_key_exists('sundayNonPremiumCommercialDeliveryIndicator', get_object_vars($data)) && null !== ($data->sundayNonPremiumCommercialDeliveryIndicator ?? null)) {
            $dataArray['SundayNonPremiumCommercialDeliveryIndicator'] = $data->sundayNonPremiumCommercialDeliveryIndicator;
        }
        if (array_key_exists('uPSPremierAccessorialIndicator', get_object_vars($data)) && null !== ($data->uPSPremierAccessorialIndicator ?? null)) {
            $dataArray['UPSPremierAccessorialIndicator'] = $data->uPSPremierAccessorialIndicator;
        }
        if (array_key_exists('uPSPremierCategoryCode', get_object_vars($data)) && null !== ($data->uPSPremierCategoryCode ?? null)) {
            $dataArray['UPSPremierCategoryCode'] = $data->uPSPremierCategoryCode;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\SubscriptionFileManifest::class => false];
    }
}