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
class SubscriptionFileExceptionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\SubscriptionFileException::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\SubscriptionFileException::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\SubscriptionFileException();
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
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ExceptionPackageReferenceNumber::class, 'json', $context);
            }
            $object->packageReferenceNumber = $values;
            unset($data['PackageReferenceNumber']);
        }
        if (\array_key_exists('ShipmentReferenceNumber', $data)) {
            $values_1 = [];
            foreach ($data['ShipmentReferenceNumber'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ExceptionShipmentReferenceNumber::class, 'json', $context);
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
        if (\array_key_exists('UpdatedAddress', $data)) {
            $object->updatedAddress = $this->denormalizer->denormalize($data['UpdatedAddress'], \ShipStream\Ups\Api\Model\ExceptionUpdatedAddress::class, 'json', $context);
            unset($data['UpdatedAddress']);
        }
        if (\array_key_exists('StatusCode', $data)) {
            $object->statusCode = $data['StatusCode'];
            unset($data['StatusCode']);
        }
        if (\array_key_exists('StatusDescription', $data)) {
            $object->statusDescription = $data['StatusDescription'];
            unset($data['StatusDescription']);
        }
        if (\array_key_exists('ReasonCode', $data)) {
            $object->reasonCode = $data['ReasonCode'];
            unset($data['ReasonCode']);
        }
        if (\array_key_exists('ReasonDescription', $data)) {
            $object->reasonDescription = $data['ReasonDescription'];
            unset($data['ReasonDescription']);
        }
        if (\array_key_exists('Resolution', $data)) {
            $object->resolution = $this->denormalizer->denormalize($data['Resolution'], \ShipStream\Ups\Api\Model\ExceptionResolution::class, 'json', $context);
            unset($data['Resolution']);
        }
        if (\array_key_exists('RescheduledDeliveryDate', $data)) {
            $object->rescheduledDeliveryDate = $data['RescheduledDeliveryDate'];
            unset($data['RescheduledDeliveryDate']);
        }
        if (\array_key_exists('RescheduledDeliveryTime', $data)) {
            $object->rescheduledDeliveryTime = $data['RescheduledDeliveryTime'];
            unset($data['RescheduledDeliveryTime']);
        }
        if (\array_key_exists('ActivityLocation', $data)) {
            $object->activityLocation = $this->denormalizer->denormalize($data['ActivityLocation'], \ShipStream\Ups\Api\Model\ExceptionActivityLocation::class, 'json', $context);
            unset($data['ActivityLocation']);
        }
        if (\array_key_exists('BillToAccount', $data)) {
            $object->billToAccount = $this->denormalizer->denormalize($data['BillToAccount'], \ShipStream\Ups\Api\Model\ExceptionBillToAccount::class, 'json', $context);
            unset($data['BillToAccount']);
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
        if (array_key_exists('updatedAddress', get_object_vars($data)) && null !== ($data->updatedAddress ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->updatedAddress, 'json', $context);
            $dataArray['UpdatedAddress'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('statusCode', get_object_vars($data)) && null !== ($data->statusCode ?? null)) {
            $dataArray['StatusCode'] = $data->statusCode;
        }
        if (array_key_exists('statusDescription', get_object_vars($data)) && null !== ($data->statusDescription ?? null)) {
            $dataArray['StatusDescription'] = $data->statusDescription;
        }
        if (array_key_exists('reasonCode', get_object_vars($data)) && null !== ($data->reasonCode ?? null)) {
            $dataArray['ReasonCode'] = $data->reasonCode;
        }
        if (array_key_exists('reasonDescription', get_object_vars($data)) && null !== ($data->reasonDescription ?? null)) {
            $dataArray['ReasonDescription'] = $data->reasonDescription;
        }
        if (array_key_exists('resolution', get_object_vars($data)) && null !== ($data->resolution ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->resolution, 'json', $context);
            $dataArray['Resolution'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('rescheduledDeliveryDate', get_object_vars($data)) && null !== ($data->rescheduledDeliveryDate ?? null)) {
            $dataArray['RescheduledDeliveryDate'] = $data->rescheduledDeliveryDate;
        }
        if (array_key_exists('rescheduledDeliveryTime', get_object_vars($data)) && null !== ($data->rescheduledDeliveryTime ?? null)) {
            $dataArray['RescheduledDeliveryTime'] = $data->rescheduledDeliveryTime;
        }
        if (array_key_exists('activityLocation', get_object_vars($data)) && null !== ($data->activityLocation ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->activityLocation, 'json', $context);
            $dataArray['ActivityLocation'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('billToAccount', get_object_vars($data)) && null !== ($data->billToAccount ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->billToAccount, 'json', $context);
            $dataArray['BillToAccount'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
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
        return [\ShipStream\Ups\Api\Model\SubscriptionFileException::class => false];
    }
}