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
class SubscriptionFileDeliveryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\SubscriptionFileDelivery::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\SubscriptionFileDelivery::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\SubscriptionFileDelivery();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PackageReferenceNumber', $data)) {
            $values = [];
            foreach ($data['PackageReferenceNumber'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\DeliveryPackageReferenceNumber::class, 'json', $context);
            }
            $object->packageReferenceNumber = $values;
            unset($data['PackageReferenceNumber']);
        }
        if (\array_key_exists('ShipmentReferenceNumber', $data)) {
            $values_1 = [];
            foreach ($data['ShipmentReferenceNumber'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\DeliveryShipmentReferenceNumber::class, 'json', $context);
            }
            $object->shipmentReferenceNumber = $values_1;
            unset($data['ShipmentReferenceNumber']);
        }
        if (\array_key_exists('ShipperNumber', $data)) {
            $object->shipperNumber = $data['ShipperNumber'];
            unset($data['ShipperNumber']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('Date', $data)) {
            $object->date = $data['Date'];
            unset($data['Date']);
        }
        if (\array_key_exists('Time', $data)) {
            $object->time = $data['Time'];
            unset($data['Time']);
        }
        if (\array_key_exists('DriverRelease', $data)) {
            $object->driverRelease = $data['DriverRelease'];
            unset($data['DriverRelease']);
        }
        if (\array_key_exists('ActivityLocation', $data)) {
            $object->activityLocation = $this->denormalizer->denormalize($data['ActivityLocation'], \ShipStream\Ups\Api\Model\DeliveryActivityLocation::class, 'json', $context);
            unset($data['ActivityLocation']);
        }
        if (\array_key_exists('DeliveryLocation', $data)) {
            $object->deliveryLocation = $this->denormalizer->denormalize($data['DeliveryLocation'], \ShipStream\Ups\Api\Model\DeliveryDeliveryLocation::class, 'json', $context);
            unset($data['DeliveryLocation']);
        }
        if (\array_key_exists('COD', $data)) {
            $object->cOD = $this->denormalizer->denormalize($data['COD'], \ShipStream\Ups\Api\Model\DeliveryCOD::class, 'json', $context);
            unset($data['COD']);
        }
        if (\array_key_exists('BillToAccount', $data)) {
            $object->billToAccount = $this->denormalizer->denormalize($data['BillToAccount'], \ShipStream\Ups\Api\Model\DeliveryBillToAccount::class, 'json', $context);
            unset($data['BillToAccount']);
        }
        if (\array_key_exists('LastPickupDate', $data)) {
            $object->lastPickupDate = $data['LastPickupDate'];
            unset($data['LastPickupDate']);
        }
        if (\array_key_exists('AccessPointLocationID', $data)) {
            $object->accessPointLocationID = $data['AccessPointLocationID'];
            unset($data['AccessPointLocationID']);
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
        if (array_key_exists('packageReferenceNumber', get_object_vars($data)) && null !== ($data->packageReferenceNumber ?? null)) {
            $values = [];
            foreach ($data->packageReferenceNumber as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['PackageReferenceNumber'] = $values;
        }
        if (array_key_exists('shipmentReferenceNumber', get_object_vars($data)) && null !== ($data->shipmentReferenceNumber ?? null)) {
            $values_1 = [];
            foreach ($data->shipmentReferenceNumber as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['ShipmentReferenceNumber'] = $values_1;
        }
        $dataArray['ShipperNumber'] = $data->shipperNumber;
        $dataArray['TrackingNumber'] = $data->trackingNumber;
        $dataArray['Date'] = $data->date;
        $dataArray['Time'] = $data->time;
        if (array_key_exists('driverRelease', get_object_vars($data)) && null !== ($data->driverRelease ?? null)) {
            $dataArray['DriverRelease'] = $data->driverRelease;
        }
        if (array_key_exists('activityLocation', get_object_vars($data)) && null !== ($data->activityLocation ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->activityLocation, 'json', $context);
            $dataArray['ActivityLocation'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('deliveryLocation', get_object_vars($data)) && null !== ($data->deliveryLocation ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->deliveryLocation, 'json', $context);
            $dataArray['DeliveryLocation'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('cOD', get_object_vars($data)) && null !== ($data->cOD ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->cOD, 'json', $context);
            $dataArray['COD'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('billToAccount', get_object_vars($data)) && null !== ($data->billToAccount ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->billToAccount, 'json', $context);
            $dataArray['BillToAccount'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('lastPickupDate', get_object_vars($data)) && null !== ($data->lastPickupDate ?? null)) {
            $dataArray['LastPickupDate'] = $data->lastPickupDate;
        }
        if (array_key_exists('accessPointLocationID', get_object_vars($data)) && null !== ($data->accessPointLocationID ?? null)) {
            $dataArray['AccessPointLocationID'] = $data->accessPointLocationID;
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
        return [\ShipStream\Ups\Api\Model\SubscriptionFileDelivery::class => false];
    }
}