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
class PickupCreationRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupCreationRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupCreationRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupCreationRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Request', $data)) {
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\PickupCreationRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('RatePickupIndicator', $data)) {
            $object->ratePickupIndicator = $data['RatePickupIndicator'];
            unset($data['RatePickupIndicator']);
        }
        if (\array_key_exists('RateChartType', $data)) {
            $object->rateChartType = $data['RateChartType'];
            unset($data['RateChartType']);
        }
        if (\array_key_exists('TaxInformationIndicator', $data)) {
            $object->taxInformationIndicator = $data['TaxInformationIndicator'];
            unset($data['TaxInformationIndicator']);
        }
        if (\array_key_exists('UserLevelDiscountIndicator', $data)) {
            $object->userLevelDiscountIndicator = $data['UserLevelDiscountIndicator'];
            unset($data['UserLevelDiscountIndicator']);
        }
        if (\array_key_exists('Shipper', $data)) {
            $object->shipper = $this->denormalizer->denormalize($data['Shipper'], \ShipStream\Ups\Api\Model\PickupCreationRequestShipper::class, 'json', $context);
            unset($data['Shipper']);
        }
        if (\array_key_exists('PickupDateInfo', $data)) {
            $object->pickupDateInfo = $this->denormalizer->denormalize($data['PickupDateInfo'], \ShipStream\Ups\Api\Model\PickupCreationRequestPickupDateInfo::class, 'json', $context);
            unset($data['PickupDateInfo']);
        }
        if (\array_key_exists('PickupAddress', $data)) {
            $object->pickupAddress = $this->denormalizer->denormalize($data['PickupAddress'], \ShipStream\Ups\Api\Model\PickupCreationRequestPickupAddress::class, 'json', $context);
            unset($data['PickupAddress']);
        }
        if (\array_key_exists('AlternateAddressIndicator', $data)) {
            $object->alternateAddressIndicator = $data['AlternateAddressIndicator'];
            unset($data['AlternateAddressIndicator']);
        }
        if (\array_key_exists('PickupPiece', $data)) {
            $values = [];
            foreach ($data['PickupPiece'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PickupCreationRequestPickupPiece::class, 'json', $context);
            }
            $object->pickupPiece = $values;
            unset($data['PickupPiece']);
        }
        if (\array_key_exists('TotalWeight', $data)) {
            $object->totalWeight = $this->denormalizer->denormalize($data['TotalWeight'], \ShipStream\Ups\Api\Model\PickupCreationRequestTotalWeight::class, 'json', $context);
            unset($data['TotalWeight']);
        }
        if (\array_key_exists('OverweightIndicator', $data)) {
            $object->overweightIndicator = $data['OverweightIndicator'];
            unset($data['OverweightIndicator']);
        }
        if (\array_key_exists('TrackingData', $data)) {
            $values_1 = [];
            foreach ($data['TrackingData'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\PickupCreationRequestTrackingData::class, 'json', $context);
            }
            $object->trackingData = $values_1;
            unset($data['TrackingData']);
        }
        if (\array_key_exists('TrackingDataWithReferenceNumber', $data)) {
            $object->trackingDataWithReferenceNumber = $this->denormalizer->denormalize($data['TrackingDataWithReferenceNumber'], \ShipStream\Ups\Api\Model\PickupCreationRequestTrackingDataWithReferenceNumber::class, 'json', $context);
            unset($data['TrackingDataWithReferenceNumber']);
        }
        if (\array_key_exists('PaymentMethod', $data)) {
            $object->paymentMethod = $data['PaymentMethod'];
            unset($data['PaymentMethod']);
        }
        if (\array_key_exists('SpecialInstruction', $data)) {
            $object->specialInstruction = $data['SpecialInstruction'];
            unset($data['SpecialInstruction']);
        }
        if (\array_key_exists('ReferenceNumber', $data)) {
            $object->referenceNumber = $data['ReferenceNumber'];
            unset($data['ReferenceNumber']);
        }
        if (\array_key_exists('FreightOptions', $data)) {
            $object->freightOptions = $this->denormalizer->denormalize($data['FreightOptions'], \ShipStream\Ups\Api\Model\PickupCreationRequestFreightOptions::class, 'json', $context);
            unset($data['FreightOptions']);
        }
        if (\array_key_exists('ServiceCategory', $data)) {
            $object->serviceCategory = $data['ServiceCategory'];
            unset($data['ServiceCategory']);
        }
        if (\array_key_exists('CashType', $data)) {
            $object->cashType = $data['CashType'];
            unset($data['CashType']);
        }
        if (\array_key_exists('ShippingLabelsAvailable', $data)) {
            $object->shippingLabelsAvailable = $data['ShippingLabelsAvailable'];
            unset($data['ShippingLabelsAvailable']);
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
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['RatePickupIndicator'] = $data->ratePickupIndicator;
        if (array_key_exists('rateChartType', get_object_vars($data)) && null !== ($data->rateChartType ?? null)) {
            $dataArray['RateChartType'] = $data->rateChartType;
        }
        if (array_key_exists('taxInformationIndicator', get_object_vars($data)) && null !== ($data->taxInformationIndicator ?? null)) {
            $dataArray['TaxInformationIndicator'] = $data->taxInformationIndicator;
        }
        if (array_key_exists('userLevelDiscountIndicator', get_object_vars($data)) && null !== ($data->userLevelDiscountIndicator ?? null)) {
            $dataArray['UserLevelDiscountIndicator'] = $data->userLevelDiscountIndicator;
        }
        if (array_key_exists('shipper', get_object_vars($data)) && null !== ($data->shipper ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->shipper, 'json', $context);
            $dataArray['Shipper'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $normalized_2 = $data->pickupDateInfo === null ? null : $this->normalizer->normalize($data->pickupDateInfo, 'json', $context);
        $dataArray['PickupDateInfo'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $normalized_3 = $data->pickupAddress === null ? null : $this->normalizer->normalize($data->pickupAddress, 'json', $context);
        $dataArray['PickupAddress'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        $dataArray['AlternateAddressIndicator'] = $data->alternateAddressIndicator;
        $values = null;
        if (null !== $data->pickupPiece) {
            $values = [];
            foreach ($data->pickupPiece as $value) {
                $normalized_4 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
        }
        $dataArray['PickupPiece'] = $values;
        if (array_key_exists('totalWeight', get_object_vars($data)) && null !== ($data->totalWeight ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->totalWeight, 'json', $context);
            $dataArray['TotalWeight'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('overweightIndicator', get_object_vars($data)) && null !== ($data->overweightIndicator ?? null)) {
            $dataArray['OverweightIndicator'] = $data->overweightIndicator;
        }
        if (array_key_exists('trackingData', get_object_vars($data)) && null !== ($data->trackingData ?? null)) {
            $values_1 = [];
            foreach ($data->trackingData as $value_1) {
                $normalized_6 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
            }
            $dataArray['TrackingData'] = $values_1;
        }
        if (array_key_exists('trackingDataWithReferenceNumber', get_object_vars($data)) && null !== ($data->trackingDataWithReferenceNumber ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->trackingDataWithReferenceNumber, 'json', $context);
            $dataArray['TrackingDataWithReferenceNumber'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        $dataArray['PaymentMethod'] = $data->paymentMethod;
        if (array_key_exists('specialInstruction', get_object_vars($data)) && null !== ($data->specialInstruction ?? null)) {
            $dataArray['SpecialInstruction'] = $data->specialInstruction;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $dataArray['ReferenceNumber'] = $data->referenceNumber;
        }
        if (array_key_exists('freightOptions', get_object_vars($data)) && null !== ($data->freightOptions ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->freightOptions, 'json', $context);
            $dataArray['FreightOptions'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('serviceCategory', get_object_vars($data)) && null !== ($data->serviceCategory ?? null)) {
            $dataArray['ServiceCategory'] = $data->serviceCategory;
        }
        if (array_key_exists('cashType', get_object_vars($data)) && null !== ($data->cashType ?? null)) {
            $dataArray['CashType'] = $data->cashType;
        }
        if (array_key_exists('shippingLabelsAvailable', get_object_vars($data)) && null !== ($data->shippingLabelsAvailable ?? null)) {
            $dataArray['ShippingLabelsAvailable'] = $data->shippingLabelsAvailable;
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
        return [\ShipStream\Ups\Api\Model\PickupCreationRequest::class => false];
    }
}