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
class RateRequestShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateRequestShipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateRequestShipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateRequestShipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('OriginRecordTransactionTimestamp', $data)) {
            $object->originRecordTransactionTimestamp = $data['OriginRecordTransactionTimestamp'];
            unset($data['OriginRecordTransactionTimestamp']);
        }
        if (\array_key_exists('Shipper', $data)) {
            $object->shipper = $this->denormalizer->denormalize($data['Shipper'], \ShipStream\Ups\Api\Model\RateShipmentShipper::class, 'json', $context);
            unset($data['Shipper']);
        }
        if (\array_key_exists('ShipTo', $data)) {
            $object->shipTo = $this->denormalizer->denormalize($data['ShipTo'], \ShipStream\Ups\Api\Model\RateShipmentShipTo::class, 'json', $context);
            unset($data['ShipTo']);
        }
        if (\array_key_exists('ShipFrom', $data)) {
            $object->shipFrom = $this->denormalizer->denormalize($data['ShipFrom'], \ShipStream\Ups\Api\Model\RateShipmentShipFrom::class, 'json', $context);
            unset($data['ShipFrom']);
        }
        if (\array_key_exists('AlternateDeliveryAddress', $data)) {
            $object->alternateDeliveryAddress = $this->denormalizer->denormalize($data['AlternateDeliveryAddress'], \ShipStream\Ups\Api\Model\RateShipmentAlternateDeliveryAddress::class, 'json', $context);
            unset($data['AlternateDeliveryAddress']);
        }
        if (\array_key_exists('ShipmentIndicationType', $data)) {
            $values = [];
            foreach ($data['ShipmentIndicationType'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ShipmentShipmentIndicationType::class, 'json', $context);
            }
            $object->shipmentIndicationType = $values;
            unset($data['ShipmentIndicationType']);
        }
        if (\array_key_exists('PaymentDetails', $data)) {
            $object->paymentDetails = $this->denormalizer->denormalize($data['PaymentDetails'], \ShipStream\Ups\Api\Model\ShipmentPaymentDetails::class, 'json', $context);
            unset($data['PaymentDetails']);
        }
        if (\array_key_exists('FRSPaymentInformation', $data)) {
            $object->fRSPaymentInformation = $this->denormalizer->denormalize($data['FRSPaymentInformation'], \ShipStream\Ups\Api\Model\RateShipmentFRSPaymentInformation::class, 'json', $context);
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
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\ShipmentService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('NumOfPieces', $data)) {
            $object->numOfPieces = $data['NumOfPieces'];
            unset($data['NumOfPieces']);
        }
        if (\array_key_exists('ShipmentTotalWeight', $data)) {
            $object->shipmentTotalWeight = $this->denormalizer->denormalize($data['ShipmentTotalWeight'], \ShipStream\Ups\Api\Model\ShipmentShipmentTotalWeight::class, 'json', $context);
            unset($data['ShipmentTotalWeight']);
        }
        if (\array_key_exists('DocumentsOnlyIndicator', $data)) {
            $object->documentsOnlyIndicator = $data['DocumentsOnlyIndicator'];
            unset($data['DocumentsOnlyIndicator']);
        }
        if (\array_key_exists('Package', $data)) {
            $values_1 = [];
            foreach ($data['Package'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\RateShipmentPackage::class, 'json', $context);
            }
            $object->package = $values_1;
            unset($data['Package']);
        }
        if (\array_key_exists('ShipmentServiceOptions', $data)) {
            $object->shipmentServiceOptions = $this->denormalizer->denormalize($data['ShipmentServiceOptions'], \ShipStream\Ups\Api\Model\RateShipmentShipmentServiceOptions::class, 'json', $context);
            unset($data['ShipmentServiceOptions']);
        }
        if (\array_key_exists('ShipmentRatingOptions', $data)) {
            $object->shipmentRatingOptions = $this->denormalizer->denormalize($data['ShipmentRatingOptions'], \ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions::class, 'json', $context);
            unset($data['ShipmentRatingOptions']);
        }
        if (\array_key_exists('InvoiceLineTotal', $data)) {
            $object->invoiceLineTotal = $this->denormalizer->denormalize($data['InvoiceLineTotal'], \ShipStream\Ups\Api\Model\ShipmentInvoiceLineTotal::class, 'json', $context);
            unset($data['InvoiceLineTotal']);
        }
        if (\array_key_exists('RatingMethodRequestedIndicator', $data)) {
            $object->ratingMethodRequestedIndicator = $data['RatingMethodRequestedIndicator'];
            unset($data['RatingMethodRequestedIndicator']);
        }
        if (\array_key_exists('TaxInformationIndicator', $data)) {
            $object->taxInformationIndicator = $data['TaxInformationIndicator'];
            unset($data['TaxInformationIndicator']);
        }
        if (\array_key_exists('PromotionalDiscountInformation', $data)) {
            $object->promotionalDiscountInformation = $this->denormalizer->denormalize($data['PromotionalDiscountInformation'], \ShipStream\Ups\Api\Model\ShipmentPromotionalDiscountInformation::class, 'json', $context);
            unset($data['PromotionalDiscountInformation']);
        }
        if (\array_key_exists('DeliveryTimeInformation', $data)) {
            $object->deliveryTimeInformation = $this->denormalizer->denormalize($data['DeliveryTimeInformation'], \ShipStream\Ups\Api\Model\ShipmentDeliveryTimeInformation::class, 'json', $context);
            unset($data['DeliveryTimeInformation']);
        }
        if (\array_key_exists('MasterCartonIndicator', $data)) {
            $object->masterCartonIndicator = $data['MasterCartonIndicator'];
            unset($data['MasterCartonIndicator']);
        }
        if (\array_key_exists('WWEShipmentIndicator', $data)) {
            $object->wWEShipmentIndicator = $data['WWEShipmentIndicator'];
            unset($data['WWEShipmentIndicator']);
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
        if (array_key_exists('originRecordTransactionTimestamp', get_object_vars($data)) && null !== ($data->originRecordTransactionTimestamp ?? null)) {
            $dataArray['OriginRecordTransactionTimestamp'] = $data->originRecordTransactionTimestamp;
        }
        $normalized = $data->shipper === null ? null : $this->normalizer->normalize($data->shipper, 'json', $context);
        $dataArray['Shipper'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->shipTo === null ? null : $this->normalizer->normalize($data->shipTo, 'json', $context);
        $dataArray['ShipTo'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('shipFrom', get_object_vars($data)) && null !== ($data->shipFrom ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->shipFrom, 'json', $context);
            $dataArray['ShipFrom'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('alternateDeliveryAddress', get_object_vars($data)) && null !== ($data->alternateDeliveryAddress ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->alternateDeliveryAddress, 'json', $context);
            $dataArray['AlternateDeliveryAddress'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('shipmentIndicationType', get_object_vars($data)) && null !== ($data->shipmentIndicationType ?? null)) {
            $values = [];
            foreach ($data->shipmentIndicationType as $value) {
                $normalized_4 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['ShipmentIndicationType'] = $values;
        }
        if (array_key_exists('paymentDetails', get_object_vars($data)) && null !== ($data->paymentDetails ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->paymentDetails, 'json', $context);
            $dataArray['PaymentDetails'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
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
        if (array_key_exists('service', get_object_vars($data)) && null !== ($data->service ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->service, 'json', $context);
            $dataArray['Service'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('numOfPieces', get_object_vars($data)) && null !== ($data->numOfPieces ?? null)) {
            $dataArray['NumOfPieces'] = $data->numOfPieces;
        }
        if (array_key_exists('shipmentTotalWeight', get_object_vars($data)) && null !== ($data->shipmentTotalWeight ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->shipmentTotalWeight, 'json', $context);
            $dataArray['ShipmentTotalWeight'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('documentsOnlyIndicator', get_object_vars($data)) && null !== ($data->documentsOnlyIndicator ?? null)) {
            $dataArray['DocumentsOnlyIndicator'] = $data->documentsOnlyIndicator;
        }
        $values_1 = null;
        if (null !== $data->package) {
            $values_1 = [];
            foreach ($data->package as $value_1) {
                $normalized_10 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
            }
        }
        $dataArray['Package'] = $values_1;
        if (array_key_exists('shipmentServiceOptions', get_object_vars($data)) && null !== ($data->shipmentServiceOptions ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->shipmentServiceOptions, 'json', $context);
            $dataArray['ShipmentServiceOptions'] = \is_iterable($normalized_11) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('shipmentRatingOptions', get_object_vars($data)) && null !== ($data->shipmentRatingOptions ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->shipmentRatingOptions, 'json', $context);
            $dataArray['ShipmentRatingOptions'] = \is_iterable($normalized_12) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        if (array_key_exists('invoiceLineTotal', get_object_vars($data)) && null !== ($data->invoiceLineTotal ?? null)) {
            $normalized_13 = $this->normalizer->normalize($data->invoiceLineTotal, 'json', $context);
            $dataArray['InvoiceLineTotal'] = \is_iterable($normalized_13) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_13) : $normalized_13;
        }
        if (array_key_exists('ratingMethodRequestedIndicator', get_object_vars($data)) && null !== ($data->ratingMethodRequestedIndicator ?? null)) {
            $dataArray['RatingMethodRequestedIndicator'] = $data->ratingMethodRequestedIndicator;
        }
        if (array_key_exists('taxInformationIndicator', get_object_vars($data)) && null !== ($data->taxInformationIndicator ?? null)) {
            $dataArray['TaxInformationIndicator'] = $data->taxInformationIndicator;
        }
        if (array_key_exists('promotionalDiscountInformation', get_object_vars($data)) && null !== ($data->promotionalDiscountInformation ?? null)) {
            $normalized_14 = $this->normalizer->normalize($data->promotionalDiscountInformation, 'json', $context);
            $dataArray['PromotionalDiscountInformation'] = \is_iterable($normalized_14) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_14) : $normalized_14;
        }
        if (array_key_exists('deliveryTimeInformation', get_object_vars($data)) && null !== ($data->deliveryTimeInformation ?? null)) {
            $normalized_15 = $this->normalizer->normalize($data->deliveryTimeInformation, 'json', $context);
            $dataArray['DeliveryTimeInformation'] = \is_iterable($normalized_15) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_15) : $normalized_15;
        }
        if (array_key_exists('masterCartonIndicator', get_object_vars($data)) && null !== ($data->masterCartonIndicator ?? null)) {
            $dataArray['MasterCartonIndicator'] = $data->masterCartonIndicator;
        }
        if (array_key_exists('wWEShipmentIndicator', get_object_vars($data)) && null !== ($data->wWEShipmentIndicator ?? null)) {
            $dataArray['WWEShipmentIndicator'] = $data->wWEShipmentIndicator;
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
        return [\ShipStream\Ups\Api\Model\RateRequestShipment::class => false];
    }
}