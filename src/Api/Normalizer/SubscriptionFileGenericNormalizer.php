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
class SubscriptionFileGenericNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\SubscriptionFileGeneric::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\SubscriptionFileGeneric::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\SubscriptionFileGeneric();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ActivityType', $data)) {
            $object->activityType = $data['ActivityType'];
            unset($data['ActivityType']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('ShipperNumber', $data)) {
            $object->shipperNumber = $data['ShipperNumber'];
            unset($data['ShipperNumber']);
        }
        if (\array_key_exists('ShipmentReferenceNumber', $data)) {
            $values = [];
            foreach ($data['ShipmentReferenceNumber'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\GenericShipmentReferenceNumber::class, 'json', $context);
            }
            $object->shipmentReferenceNumber = $values;
            unset($data['ShipmentReferenceNumber']);
        }
        if (\array_key_exists('PackageReferenceNumber', $data)) {
            $values_1 = [];
            foreach ($data['PackageReferenceNumber'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\GenericPackageReferenceNumber::class, 'json', $context);
            }
            $object->packageReferenceNumber = $values_1;
            unset($data['PackageReferenceNumber']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\GenericService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('Activity', $data)) {
            $object->activity = $this->denormalizer->denormalize($data['Activity'], \ShipStream\Ups\Api\Model\GenericActivity::class, 'json', $context);
            unset($data['Activity']);
        }
        if (\array_key_exists('BillToAccount', $data)) {
            $object->billToAccount = $this->denormalizer->denormalize($data['BillToAccount'], \ShipStream\Ups\Api\Model\GenericBillToAccount::class, 'json', $context);
            unset($data['BillToAccount']);
        }
        if (\array_key_exists('ShipTo', $data)) {
            $object->shipTo = $this->denormalizer->denormalize($data['ShipTo'], \ShipStream\Ups\Api\Model\GenericShipTo::class, 'json', $context);
            unset($data['ShipTo']);
        }
        if (\array_key_exists('RescheduledDeliveryDate', $data)) {
            $object->rescheduledDeliveryDate = $data['RescheduledDeliveryDate'];
            unset($data['RescheduledDeliveryDate']);
        }
        if (\array_key_exists('FailureNotification', $data)) {
            $object->failureNotification = $this->denormalizer->denormalize($data['FailureNotification'], \ShipStream\Ups\Api\Model\GenericFailureNotification::class, 'json', $context);
            unset($data['FailureNotification']);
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
        $dataArray['ActivityType'] = $data->activityType;
        $dataArray['TrackingNumber'] = $data->trackingNumber;
        if (array_key_exists('shipperNumber', get_object_vars($data)) && null !== ($data->shipperNumber ?? null)) {
            $dataArray['ShipperNumber'] = $data->shipperNumber;
        }
        if (array_key_exists('shipmentReferenceNumber', get_object_vars($data)) && null !== ($data->shipmentReferenceNumber ?? null)) {
            $values = [];
            foreach ($data->shipmentReferenceNumber as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['ShipmentReferenceNumber'] = $values;
        }
        if (array_key_exists('packageReferenceNumber', get_object_vars($data)) && null !== ($data->packageReferenceNumber ?? null)) {
            $values_1 = [];
            foreach ($data->packageReferenceNumber as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['PackageReferenceNumber'] = $values_1;
        }
        if (array_key_exists('service', get_object_vars($data)) && null !== ($data->service ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->service, 'json', $context);
            $dataArray['Service'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('activity', get_object_vars($data)) && null !== ($data->activity ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->activity, 'json', $context);
            $dataArray['Activity'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('billToAccount', get_object_vars($data)) && null !== ($data->billToAccount ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->billToAccount, 'json', $context);
            $dataArray['BillToAccount'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('shipTo', get_object_vars($data)) && null !== ($data->shipTo ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->shipTo, 'json', $context);
            $dataArray['ShipTo'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('rescheduledDeliveryDate', get_object_vars($data)) && null !== ($data->rescheduledDeliveryDate ?? null)) {
            $dataArray['RescheduledDeliveryDate'] = $data->rescheduledDeliveryDate;
        }
        if (array_key_exists('failureNotification', get_object_vars($data)) && null !== ($data->failureNotification ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->failureNotification, 'json', $context);
            $dataArray['FailureNotification'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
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
        return [\ShipStream\Ups\Api\Model\SubscriptionFileGeneric::class => false];
    }
}