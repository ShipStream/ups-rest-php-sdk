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
class PackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\Package::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\Package::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\Package();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('accessPointInformation', $data)) {
            $object->accessPointInformation = $this->denormalizer->denormalize($data['accessPointInformation'], \ShipStream\Ups\Api\Model\AccessPointInformation::class, 'json', $context);
            unset($data['accessPointInformation']);
        }
        if (\array_key_exists('activity', $data)) {
            $values = [];
            foreach ($data['activity'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\Activity::class, 'json', $context);
            }
            $object->activity = $values;
            unset($data['activity']);
        }
        if (\array_key_exists('additionalAttributes', $data)) {
            $values_1 = [];
            foreach ($data['additionalAttributes'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->additionalAttributes = $values_1;
            unset($data['additionalAttributes']);
        }
        if (\array_key_exists('additionalServices', $data)) {
            $values_2 = [];
            foreach ($data['additionalServices'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->additionalServices = $values_2;
            unset($data['additionalServices']);
        }
        if (\array_key_exists('alternateTrackingNumber', $data)) {
            $values_3 = [];
            foreach ($data['alternateTrackingNumber'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \ShipStream\Ups\Api\Model\AlternateTrackingNumber::class, 'json', $context);
            }
            $object->alternateTrackingNumber = $values_3;
            unset($data['alternateTrackingNumber']);
        }
        if (\array_key_exists('currentStatus', $data)) {
            $object->currentStatus = $this->denormalizer->denormalize($data['currentStatus'], \ShipStream\Ups\Api\Model\Status::class, 'json', $context);
            unset($data['currentStatus']);
        }
        if (\array_key_exists('deliveryDate', $data)) {
            $values_4 = [];
            foreach ($data['deliveryDate'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \ShipStream\Ups\Api\Model\DeliveryDate::class, 'json', $context);
            }
            $object->deliveryDate = $values_4;
            unset($data['deliveryDate']);
        }
        if (\array_key_exists('deliveryInformation', $data)) {
            $object->deliveryInformation = $this->denormalizer->denormalize($data['deliveryInformation'], \ShipStream\Ups\Api\Model\DeliveryInformation::class, 'json', $context);
            unset($data['deliveryInformation']);
        }
        if (\array_key_exists('deliveryTime', $data)) {
            $object->deliveryTime = $this->denormalizer->denormalize($data['deliveryTime'], \ShipStream\Ups\Api\Model\DeliveryTime::class, 'json', $context);
            unset($data['deliveryTime']);
        }
        if (\array_key_exists('milestones', $data)) {
            $values_5 = [];
            foreach ($data['milestones'] as $value_5) {
                $values_5[] = $this->denormalizer->denormalize($value_5, \ShipStream\Ups\Api\Model\Milestones::class, 'json', $context);
            }
            $object->milestones = $values_5;
            unset($data['milestones']);
        }
        if (\array_key_exists('packageAddress', $data)) {
            $values_6 = [];
            foreach ($data['packageAddress'] as $value_6) {
                $values_6[] = $this->denormalizer->denormalize($value_6, \ShipStream\Ups\Api\Model\PackageAddress::class, 'json', $context);
            }
            $object->packageAddress = $values_6;
            unset($data['packageAddress']);
        }
        if (\array_key_exists('packageCount', $data)) {
            $object->packageCount = $data['packageCount'];
            unset($data['packageCount']);
        }
        if (\array_key_exists('paymentInformation', $data)) {
            $values_7 = [];
            foreach ($data['paymentInformation'] as $value_7) {
                $values_7[] = $this->denormalizer->denormalize($value_7, \ShipStream\Ups\Api\Model\PaymentInformation::class, 'json', $context);
            }
            $object->paymentInformation = $values_7;
            unset($data['paymentInformation']);
        }
        if (\array_key_exists('referenceNumber', $data)) {
            $values_8 = [];
            foreach ($data['referenceNumber'] as $value_8) {
                $values_8[] = $this->denormalizer->denormalize($value_8, \ShipStream\Ups\Api\Model\ReferenceNumber::class, 'json', $context);
            }
            $object->referenceNumber = $values_8;
            unset($data['referenceNumber']);
        }
        if (\array_key_exists('service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['service'], \ShipStream\Ups\Api\Model\Service::class, 'json', $context);
            unset($data['service']);
        }
        if (\array_key_exists('statusCode', $data)) {
            $object->statusCode = $data['statusCode'];
            unset($data['statusCode']);
        }
        if (\array_key_exists('statusDescription', $data)) {
            $object->statusDescription = $data['statusDescription'];
            unset($data['statusDescription']);
        }
        if (\array_key_exists('suppressionIndicators', $data)) {
            $values_9 = [];
            foreach ($data['suppressionIndicators'] as $value_9) {
                $values_9[] = $value_9;
            }
            $object->suppressionIndicators = $values_9;
            unset($data['suppressionIndicators']);
        }
        if (\array_key_exists('trackingNumber', $data)) {
            $object->trackingNumber = $data['trackingNumber'];
            unset($data['trackingNumber']);
        }
        if (\array_key_exists('weight', $data) && $data['weight'] !== null) {
            $object->weight = $this->denormalizer->denormalize($data['weight'], \ShipStream\Ups\Api\Model\Weight::class, 'json', $context);
            unset($data['weight']);
        }
        elseif (\array_key_exists('weight', $data)) {
            $object->weight = null;
            unset($data['weight']);
        }
        foreach ($data as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_10;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('accessPointInformation', get_object_vars($data)) && null !== ($data->accessPointInformation ?? null)) {
            $normalized = $this->normalizer->normalize($data->accessPointInformation, 'json', $context);
            $dataArray['accessPointInformation'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('activity', get_object_vars($data)) && null !== ($data->activity ?? null)) {
            $values = [];
            foreach ($data->activity as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['activity'] = $values;
        }
        if (array_key_exists('additionalAttributes', get_object_vars($data)) && null !== ($data->additionalAttributes ?? null)) {
            $values_1 = [];
            foreach ($data->additionalAttributes as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['additionalAttributes'] = $values_1;
        }
        if (array_key_exists('additionalServices', get_object_vars($data)) && null !== ($data->additionalServices ?? null)) {
            $values_2 = [];
            foreach ($data->additionalServices as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['additionalServices'] = $values_2;
        }
        if (array_key_exists('alternateTrackingNumber', get_object_vars($data)) && null !== ($data->alternateTrackingNumber ?? null)) {
            $values_3 = [];
            foreach ($data->alternateTrackingNumber as $value_3) {
                $normalized_2 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values_3[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['alternateTrackingNumber'] = $values_3;
        }
        if (array_key_exists('currentStatus', get_object_vars($data)) && null !== ($data->currentStatus ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->currentStatus, 'json', $context);
            $dataArray['currentStatus'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('deliveryDate', get_object_vars($data)) && null !== ($data->deliveryDate ?? null)) {
            $values_4 = [];
            foreach ($data->deliveryDate as $value_4) {
                $normalized_4 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_4[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['deliveryDate'] = $values_4;
        }
        if (array_key_exists('deliveryInformation', get_object_vars($data)) && null !== ($data->deliveryInformation ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->deliveryInformation, 'json', $context);
            $dataArray['deliveryInformation'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('deliveryTime', get_object_vars($data)) && null !== ($data->deliveryTime ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->deliveryTime, 'json', $context);
            $dataArray['deliveryTime'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('milestones', get_object_vars($data)) && null !== ($data->milestones ?? null)) {
            $values_5 = [];
            foreach ($data->milestones as $value_5) {
                $normalized_7 = $value_5 === null ? null : $this->normalizer->normalize($value_5, 'json', $context);
                $values_5[] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
            }
            $dataArray['milestones'] = $values_5;
        }
        if (array_key_exists('packageAddress', get_object_vars($data)) && null !== ($data->packageAddress ?? null)) {
            $values_6 = [];
            foreach ($data->packageAddress as $value_6) {
                $normalized_8 = $value_6 === null ? null : $this->normalizer->normalize($value_6, 'json', $context);
                $values_6[] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
            }
            $dataArray['packageAddress'] = $values_6;
        }
        if (array_key_exists('packageCount', get_object_vars($data)) && null !== ($data->packageCount ?? null)) {
            $dataArray['packageCount'] = $data->packageCount;
        }
        if (array_key_exists('paymentInformation', get_object_vars($data)) && null !== ($data->paymentInformation ?? null)) {
            $values_7 = [];
            foreach ($data->paymentInformation as $value_7) {
                $normalized_9 = $value_7 === null ? null : $this->normalizer->normalize($value_7, 'json', $context);
                $values_7[] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['paymentInformation'] = $values_7;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $values_8 = [];
            foreach ($data->referenceNumber as $value_8) {
                $normalized_10 = $value_8 === null ? null : $this->normalizer->normalize($value_8, 'json', $context);
                $values_8[] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
            }
            $dataArray['referenceNumber'] = $values_8;
        }
        if (array_key_exists('service', get_object_vars($data)) && null !== ($data->service ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->service, 'json', $context);
            $dataArray['service'] = \is_iterable($normalized_11) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('statusCode', get_object_vars($data)) && null !== ($data->statusCode ?? null)) {
            $dataArray['statusCode'] = $data->statusCode;
        }
        if (array_key_exists('statusDescription', get_object_vars($data)) && null !== ($data->statusDescription ?? null)) {
            $dataArray['statusDescription'] = $data->statusDescription;
        }
        if (array_key_exists('suppressionIndicators', get_object_vars($data)) && null !== ($data->suppressionIndicators ?? null)) {
            $values_9 = [];
            foreach ($data->suppressionIndicators as $value_9) {
                $values_9[] = $value_9;
            }
            $dataArray['suppressionIndicators'] = $values_9;
        }
        if (array_key_exists('trackingNumber', get_object_vars($data)) && null !== ($data->trackingNumber ?? null)) {
            $dataArray['trackingNumber'] = $data->trackingNumber;
        }
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->weight, 'json', $context);
            $dataArray['weight'] = \is_iterable($normalized_12) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_10;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\Package::class => false];
    }
}