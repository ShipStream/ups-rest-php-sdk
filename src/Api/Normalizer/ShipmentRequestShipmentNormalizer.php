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
class ShipmentRequestShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentRequestShipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentRequestShipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentRequestShipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
            unset($data['Description']);
        }
        if (\array_key_exists('ReturnService', $data)) {
            $object->returnService = $this->denormalizer->denormalize($data['ReturnService'], \ShipStream\Ups\Api\Model\ShipmentReturnService::class, 'json', $context);
            unset($data['ReturnService']);
        }
        if (\array_key_exists('DocumentsOnlyIndicator', $data)) {
            $object->documentsOnlyIndicator = $data['DocumentsOnlyIndicator'];
            unset($data['DocumentsOnlyIndicator']);
        }
        if (\array_key_exists('Shipper', $data)) {
            $object->shipper = $this->denormalizer->denormalize($data['Shipper'], \ShipStream\Ups\Api\Model\ShipmentShipper::class, 'json', $context);
            unset($data['Shipper']);
        }
        if (\array_key_exists('ShipTo', $data)) {
            $object->shipTo = $this->denormalizer->denormalize($data['ShipTo'], \ShipStream\Ups\Api\Model\ShipmentShipTo::class, 'json', $context);
            unset($data['ShipTo']);
        }
        if (\array_key_exists('AlternateDeliveryAddress', $data)) {
            $object->alternateDeliveryAddress = $this->denormalizer->denormalize($data['AlternateDeliveryAddress'], \ShipStream\Ups\Api\Model\ShipmentAlternateDeliveryAddress::class, 'json', $context);
            unset($data['AlternateDeliveryAddress']);
        }
        if (\array_key_exists('ShipFrom', $data)) {
            $object->shipFrom = $this->denormalizer->denormalize($data['ShipFrom'], \ShipStream\Ups\Api\Model\ShipmentShipFrom::class, 'json', $context);
            unset($data['ShipFrom']);
        }
        if (\array_key_exists('PaymentInformation', $data)) {
            $object->paymentInformation = $this->denormalizer->denormalize($data['PaymentInformation'], \ShipStream\Ups\Api\Model\ShipmentPaymentInformation::class, 'json', $context);
            unset($data['PaymentInformation']);
        }
        if (\array_key_exists('FRSPaymentInformation', $data)) {
            $object->fRSPaymentInformation = $this->denormalizer->denormalize($data['FRSPaymentInformation'], \ShipStream\Ups\Api\Model\ShipmentFRSPaymentInformation::class, 'json', $context);
            unset($data['FRSPaymentInformation']);
        }
        if (\array_key_exists('FreightShipmentInformation', $data)) {
            $object->freightShipmentInformation = $this->denormalizer->denormalize($data['FreightShipmentInformation'], \ShipStream\Ups\Api\Model\ShipmentFreightShipmentInformation::class, 'json', $context);
            unset($data['FreightShipmentInformation']);
        }
        if (\array_key_exists('GoodsNotInFreeCirculationIndicator', $data)) {
            $object->goodsNotInFreeCirculationIndicator = $data['GoodsNotInFreeCirculationIndicator'];
            unset($data['GoodsNotInFreeCirculationIndicator']);
        }
        if (\array_key_exists('PromotionalDiscountInformation', $data)) {
            $object->promotionalDiscountInformation = $this->denormalizer->denormalize($data['PromotionalDiscountInformation'], \ShipStream\Ups\Api\Model\ShipmentPromotionalDiscountInformation::class, 'json', $context);
            unset($data['PromotionalDiscountInformation']);
        }
        if (\array_key_exists('DGSignatoryInfo', $data)) {
            $object->dGSignatoryInfo = $this->denormalizer->denormalize($data['DGSignatoryInfo'], \ShipStream\Ups\Api\Model\ShipmentDGSignatoryInfo::class, 'json', $context);
            unset($data['DGSignatoryInfo']);
        }
        if (\array_key_exists('ShipmentRatingOptions', $data)) {
            $object->shipmentRatingOptions = $this->denormalizer->denormalize($data['ShipmentRatingOptions'], \ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions::class, 'json', $context);
            unset($data['ShipmentRatingOptions']);
        }
        if (\array_key_exists('MovementReferenceNumber', $data)) {
            $object->movementReferenceNumber = $data['MovementReferenceNumber'];
            unset($data['MovementReferenceNumber']);
        }
        if (\array_key_exists('ReferenceNumber', $data)) {
            $values = [];
            foreach ($data['ReferenceNumber'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ShipmentReferenceNumber::class, 'json', $context);
            }
            $object->referenceNumber = $values;
            unset($data['ReferenceNumber']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\ShipmentService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('InvoiceLineTotal', $data)) {
            $object->invoiceLineTotal = $this->denormalizer->denormalize($data['InvoiceLineTotal'], \ShipStream\Ups\Api\Model\ShipmentInvoiceLineTotal::class, 'json', $context);
            unset($data['InvoiceLineTotal']);
        }
        if (\array_key_exists('NumOfPiecesInShipment', $data)) {
            $object->numOfPiecesInShipment = $data['NumOfPiecesInShipment'];
            unset($data['NumOfPiecesInShipment']);
        }
        if (\array_key_exists('USPSEndorsement', $data)) {
            $object->uSPSEndorsement = $data['USPSEndorsement'];
            unset($data['USPSEndorsement']);
        }
        if (\array_key_exists('MILabelCN22Indicator', $data)) {
            $object->mILabelCN22Indicator = $data['MILabelCN22Indicator'];
            unset($data['MILabelCN22Indicator']);
        }
        if (\array_key_exists('SubClassification', $data)) {
            $object->subClassification = $data['SubClassification'];
            unset($data['SubClassification']);
        }
        if (\array_key_exists('CostCenter', $data)) {
            $object->costCenter = $data['CostCenter'];
            unset($data['CostCenter']);
        }
        if (\array_key_exists('CostCenterBarcodeIndicator', $data)) {
            $object->costCenterBarcodeIndicator = $data['CostCenterBarcodeIndicator'];
            unset($data['CostCenterBarcodeIndicator']);
        }
        if (\array_key_exists('PackageID', $data)) {
            $object->packageID = $data['PackageID'];
            unset($data['PackageID']);
        }
        if (\array_key_exists('PackageIDBarcodeIndicator', $data)) {
            $object->packageIDBarcodeIndicator = $data['PackageIDBarcodeIndicator'];
            unset($data['PackageIDBarcodeIndicator']);
        }
        if (\array_key_exists('IrregularIndicator', $data)) {
            $object->irregularIndicator = $data['IrregularIndicator'];
            unset($data['IrregularIndicator']);
        }
        if (\array_key_exists('ShipmentIndicationType', $data)) {
            $values_1 = [];
            foreach ($data['ShipmentIndicationType'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ShipmentShipmentIndicationType::class, 'json', $context);
            }
            $object->shipmentIndicationType = $values_1;
            unset($data['ShipmentIndicationType']);
        }
        if (\array_key_exists('MIDualReturnShipmentKey', $data)) {
            $object->mIDualReturnShipmentKey = $data['MIDualReturnShipmentKey'];
            unset($data['MIDualReturnShipmentKey']);
        }
        if (\array_key_exists('MIDualReturnShipmentIndicator', $data)) {
            $object->mIDualReturnShipmentIndicator = $data['MIDualReturnShipmentIndicator'];
            unset($data['MIDualReturnShipmentIndicator']);
        }
        if (\array_key_exists('RatingMethodRequestedIndicator', $data)) {
            $object->ratingMethodRequestedIndicator = $data['RatingMethodRequestedIndicator'];
            unset($data['RatingMethodRequestedIndicator']);
        }
        if (\array_key_exists('TaxInformationIndicator', $data)) {
            $object->taxInformationIndicator = $data['TaxInformationIndicator'];
            unset($data['TaxInformationIndicator']);
        }
        if (\array_key_exists('ShipmentServiceOptions', $data)) {
            $object->shipmentServiceOptions = $this->denormalizer->denormalize($data['ShipmentServiceOptions'], \ShipStream\Ups\Api\Model\ShipmentShipmentServiceOptions::class, 'json', $context);
            unset($data['ShipmentServiceOptions']);
        }
        if (\array_key_exists('Locale', $data)) {
            $object->locale = $data['Locale'];
            unset($data['Locale']);
        }
        if (\array_key_exists('ShipmentValueThresholdCode', $data)) {
            $object->shipmentValueThresholdCode = $data['ShipmentValueThresholdCode'];
            unset($data['ShipmentValueThresholdCode']);
        }
        if (\array_key_exists('MasterCartonID', $data)) {
            $object->masterCartonID = $data['MasterCartonID'];
            unset($data['MasterCartonID']);
        }
        if (\array_key_exists('MasterCartonIndicator', $data)) {
            $object->masterCartonIndicator = $data['MasterCartonIndicator'];
            unset($data['MasterCartonIndicator']);
        }
        if (\array_key_exists('ShipmentDate', $data)) {
            $object->shipmentDate = $data['ShipmentDate'];
            unset($data['ShipmentDate']);
        }
        if (\array_key_exists('Package', $data)) {
            $values_2 = [];
            foreach ($data['Package'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\ShipmentPackage::class, 'json', $context);
            }
            $object->package = $values_2;
            unset($data['Package']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['Description'] = $data->description;
        }
        if (array_key_exists('returnService', get_object_vars($data)) && null !== ($data->returnService ?? null)) {
            $normalized = $this->normalizer->normalize($data->returnService, 'json', $context);
            $dataArray['ReturnService'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('documentsOnlyIndicator', get_object_vars($data)) && null !== ($data->documentsOnlyIndicator ?? null)) {
            $dataArray['DocumentsOnlyIndicator'] = $data->documentsOnlyIndicator;
        }
        $normalized_1 = $data->shipper === null ? null : $this->normalizer->normalize($data->shipper, 'json', $context);
        $dataArray['Shipper'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $normalized_2 = $data->shipTo === null ? null : $this->normalizer->normalize($data->shipTo, 'json', $context);
        $dataArray['ShipTo'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (array_key_exists('alternateDeliveryAddress', get_object_vars($data)) && null !== ($data->alternateDeliveryAddress ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->alternateDeliveryAddress, 'json', $context);
            $dataArray['AlternateDeliveryAddress'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('shipFrom', get_object_vars($data)) && null !== ($data->shipFrom ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->shipFrom, 'json', $context);
            $dataArray['ShipFrom'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('paymentInformation', get_object_vars($data)) && null !== ($data->paymentInformation ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->paymentInformation, 'json', $context);
            $dataArray['PaymentInformation'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('fRSPaymentInformation', get_object_vars($data)) && null !== ($data->fRSPaymentInformation ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->fRSPaymentInformation, 'json', $context);
            $dataArray['FRSPaymentInformation'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('freightShipmentInformation', get_object_vars($data)) && null !== ($data->freightShipmentInformation ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->freightShipmentInformation, 'json', $context);
            $dataArray['FreightShipmentInformation'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('goodsNotInFreeCirculationIndicator', get_object_vars($data)) && null !== ($data->goodsNotInFreeCirculationIndicator ?? null)) {
            $dataArray['GoodsNotInFreeCirculationIndicator'] = $data->goodsNotInFreeCirculationIndicator;
        }
        if (array_key_exists('promotionalDiscountInformation', get_object_vars($data)) && null !== ($data->promotionalDiscountInformation ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->promotionalDiscountInformation, 'json', $context);
            $dataArray['PromotionalDiscountInformation'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('dGSignatoryInfo', get_object_vars($data)) && null !== ($data->dGSignatoryInfo ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->dGSignatoryInfo, 'json', $context);
            $dataArray['DGSignatoryInfo'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('shipmentRatingOptions', get_object_vars($data)) && null !== ($data->shipmentRatingOptions ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->shipmentRatingOptions, 'json', $context);
            $dataArray['ShipmentRatingOptions'] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('movementReferenceNumber', get_object_vars($data)) && null !== ($data->movementReferenceNumber ?? null)) {
            $dataArray['MovementReferenceNumber'] = $data->movementReferenceNumber;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $values = [];
            foreach ($data->referenceNumber as $value) {
                $normalized_11 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_11) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_11) : $normalized_11;
            }
            $dataArray['ReferenceNumber'] = $values;
        }
        $normalized_12 = $data->service === null ? null : $this->normalizer->normalize($data->service, 'json', $context);
        $dataArray['Service'] = \is_iterable($normalized_12) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_12) : $normalized_12;
        if (array_key_exists('invoiceLineTotal', get_object_vars($data)) && null !== ($data->invoiceLineTotal ?? null)) {
            $normalized_13 = $this->normalizer->normalize($data->invoiceLineTotal, 'json', $context);
            $dataArray['InvoiceLineTotal'] = \is_iterable($normalized_13) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_13) : $normalized_13;
        }
        if (array_key_exists('numOfPiecesInShipment', get_object_vars($data)) && null !== ($data->numOfPiecesInShipment ?? null)) {
            $dataArray['NumOfPiecesInShipment'] = $data->numOfPiecesInShipment;
        }
        if (array_key_exists('uSPSEndorsement', get_object_vars($data)) && null !== ($data->uSPSEndorsement ?? null)) {
            $dataArray['USPSEndorsement'] = $data->uSPSEndorsement;
        }
        if (array_key_exists('mILabelCN22Indicator', get_object_vars($data)) && null !== ($data->mILabelCN22Indicator ?? null)) {
            $dataArray['MILabelCN22Indicator'] = $data->mILabelCN22Indicator;
        }
        if (array_key_exists('subClassification', get_object_vars($data)) && null !== ($data->subClassification ?? null)) {
            $dataArray['SubClassification'] = $data->subClassification;
        }
        if (array_key_exists('costCenter', get_object_vars($data)) && null !== ($data->costCenter ?? null)) {
            $dataArray['CostCenter'] = $data->costCenter;
        }
        if (array_key_exists('costCenterBarcodeIndicator', get_object_vars($data)) && null !== ($data->costCenterBarcodeIndicator ?? null)) {
            $dataArray['CostCenterBarcodeIndicator'] = $data->costCenterBarcodeIndicator;
        }
        if (array_key_exists('packageID', get_object_vars($data)) && null !== ($data->packageID ?? null)) {
            $dataArray['PackageID'] = $data->packageID;
        }
        if (array_key_exists('packageIDBarcodeIndicator', get_object_vars($data)) && null !== ($data->packageIDBarcodeIndicator ?? null)) {
            $dataArray['PackageIDBarcodeIndicator'] = $data->packageIDBarcodeIndicator;
        }
        if (array_key_exists('irregularIndicator', get_object_vars($data)) && null !== ($data->irregularIndicator ?? null)) {
            $dataArray['IrregularIndicator'] = $data->irregularIndicator;
        }
        if (array_key_exists('shipmentIndicationType', get_object_vars($data)) && null !== ($data->shipmentIndicationType ?? null)) {
            $values_1 = [];
            foreach ($data->shipmentIndicationType as $value_1) {
                $normalized_14 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_14) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_14) : $normalized_14;
            }
            $dataArray['ShipmentIndicationType'] = $values_1;
        }
        if (array_key_exists('mIDualReturnShipmentKey', get_object_vars($data)) && null !== ($data->mIDualReturnShipmentKey ?? null)) {
            $dataArray['MIDualReturnShipmentKey'] = $data->mIDualReturnShipmentKey;
        }
        if (array_key_exists('mIDualReturnShipmentIndicator', get_object_vars($data)) && null !== ($data->mIDualReturnShipmentIndicator ?? null)) {
            $dataArray['MIDualReturnShipmentIndicator'] = $data->mIDualReturnShipmentIndicator;
        }
        if (array_key_exists('ratingMethodRequestedIndicator', get_object_vars($data)) && null !== ($data->ratingMethodRequestedIndicator ?? null)) {
            $dataArray['RatingMethodRequestedIndicator'] = $data->ratingMethodRequestedIndicator;
        }
        if (array_key_exists('taxInformationIndicator', get_object_vars($data)) && null !== ($data->taxInformationIndicator ?? null)) {
            $dataArray['TaxInformationIndicator'] = $data->taxInformationIndicator;
        }
        if (array_key_exists('shipmentServiceOptions', get_object_vars($data)) && null !== ($data->shipmentServiceOptions ?? null)) {
            $normalized_15 = $this->normalizer->normalize($data->shipmentServiceOptions, 'json', $context);
            $dataArray['ShipmentServiceOptions'] = \is_iterable($normalized_15) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_15) : $normalized_15;
        }
        if (array_key_exists('locale', get_object_vars($data)) && null !== ($data->locale ?? null)) {
            $dataArray['Locale'] = $data->locale;
        }
        if (array_key_exists('shipmentValueThresholdCode', get_object_vars($data)) && null !== ($data->shipmentValueThresholdCode ?? null)) {
            $dataArray['ShipmentValueThresholdCode'] = $data->shipmentValueThresholdCode;
        }
        if (array_key_exists('masterCartonID', get_object_vars($data)) && null !== ($data->masterCartonID ?? null)) {
            $dataArray['MasterCartonID'] = $data->masterCartonID;
        }
        if (array_key_exists('masterCartonIndicator', get_object_vars($data)) && null !== ($data->masterCartonIndicator ?? null)) {
            $dataArray['MasterCartonIndicator'] = $data->masterCartonIndicator;
        }
        if (array_key_exists('shipmentDate', get_object_vars($data)) && null !== ($data->shipmentDate ?? null)) {
            $dataArray['ShipmentDate'] = $data->shipmentDate;
        }
        $values_2 = null;
        if (null !== $data->package) {
            $values_2 = [];
            foreach ($data->package as $value_2) {
                $normalized_16 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_16) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_16) : $normalized_16;
            }
        }
        $dataArray['Package'] = $values_2;
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ShipmentRequestShipment::class => false];
    }
}