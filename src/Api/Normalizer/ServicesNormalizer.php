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
class ServicesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\Services::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\Services::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\Services();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('serviceLevel', $data)) {
            $object->serviceLevel = $data['serviceLevel'];
            unset($data['serviceLevel']);
        }
        if (\array_key_exists('serviceLevelDescription', $data)) {
            $object->serviceLevelDescription = $data['serviceLevelDescription'];
            unset($data['serviceLevelDescription']);
        }
        if (\array_key_exists('shipDate', $data)) {
            $object->shipDate = $data['shipDate'];
            unset($data['shipDate']);
        }
        if (\array_key_exists('deliveryDate', $data)) {
            $object->deliveryDate = $data['deliveryDate'];
            unset($data['deliveryDate']);
        }
        if (\array_key_exists('commitTime', $data)) {
            $object->commitTime = $data['commitTime'];
            unset($data['commitTime']);
        }
        if (\array_key_exists('deliveryTime', $data)) {
            $object->deliveryTime = $data['deliveryTime'];
            unset($data['deliveryTime']);
        }
        if (\array_key_exists('deliveryDayOfWeek', $data)) {
            $object->deliveryDayOfWeek = $data['deliveryDayOfWeek'];
            unset($data['deliveryDayOfWeek']);
        }
        if (\array_key_exists('nextDayPickupIndicator', $data)) {
            $object->nextDayPickupIndicator = $data['nextDayPickupIndicator'];
            unset($data['nextDayPickupIndicator']);
        }
        if (\array_key_exists('saturdayPickupIndicator', $data)) {
            $object->saturdayPickupIndicator = $data['saturdayPickupIndicator'];
            unset($data['saturdayPickupIndicator']);
        }
        if (\array_key_exists('saturdayDeliveryDate', $data)) {
            $object->saturdayDeliveryDate = $data['saturdayDeliveryDate'];
            unset($data['saturdayDeliveryDate']);
        }
        if (\array_key_exists('saturdayDeliveryTime', $data)) {
            $object->saturdayDeliveryTime = $data['saturdayDeliveryTime'];
            unset($data['saturdayDeliveryTime']);
        }
        if (\array_key_exists('serviceRemarksText', $data)) {
            $object->serviceRemarksText = $data['serviceRemarksText'];
            unset($data['serviceRemarksText']);
        }
        if (\array_key_exists('guaranteeIndicator', $data)) {
            $object->guaranteeIndicator = $data['guaranteeIndicator'];
            unset($data['guaranteeIndicator']);
        }
        if (\array_key_exists('totalTransitDays', $data)) {
            $object->totalTransitDays = $data['totalTransitDays'];
            unset($data['totalTransitDays']);
        }
        if (\array_key_exists('businessTransitDays', $data)) {
            $object->businessTransitDays = $data['businessTransitDays'];
            unset($data['businessTransitDays']);
        }
        if (\array_key_exists('restDaysCount', $data)) {
            $object->restDaysCount = $data['restDaysCount'];
            unset($data['restDaysCount']);
        }
        if (\array_key_exists('holidayCount', $data)) {
            $object->holidayCount = $data['holidayCount'];
            unset($data['holidayCount']);
        }
        if (\array_key_exists('delayCount', $data)) {
            $object->delayCount = $data['delayCount'];
            unset($data['delayCount']);
        }
        if (\array_key_exists('pickupDate', $data)) {
            $object->pickupDate = $data['pickupDate'];
            unset($data['pickupDate']);
        }
        if (\array_key_exists('pickupTime', $data)) {
            $object->pickupTime = $data['pickupTime'];
            unset($data['pickupTime']);
        }
        if (\array_key_exists('cstccutoffTime', $data)) {
            $object->cstccutoffTime = $data['cstccutoffTime'];
            unset($data['cstccutoffTime']);
        }
        if (\array_key_exists('poddate', $data)) {
            $object->poddate = $data['poddate'];
            unset($data['poddate']);
        }
        if (\array_key_exists('poddays', $data)) {
            $object->poddays = $data['poddays'];
            unset($data['poddays']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['serviceLevel'] = $data->serviceLevel;
        $dataArray['serviceLevelDescription'] = $data->serviceLevelDescription;
        $dataArray['shipDate'] = $data->shipDate;
        $dataArray['deliveryDate'] = $data->deliveryDate;
        $dataArray['commitTime'] = $data->commitTime;
        $dataArray['deliveryTime'] = $data->deliveryTime;
        $dataArray['deliveryDayOfWeek'] = $data->deliveryDayOfWeek;
        $dataArray['nextDayPickupIndicator'] = $data->nextDayPickupIndicator;
        $dataArray['saturdayPickupIndicator'] = $data->saturdayPickupIndicator;
        if (array_key_exists('saturdayDeliveryDate', get_object_vars($data)) && null !== ($data->saturdayDeliveryDate ?? null)) {
            $dataArray['saturdayDeliveryDate'] = $data->saturdayDeliveryDate;
        }
        if (array_key_exists('saturdayDeliveryTime', get_object_vars($data)) && null !== ($data->saturdayDeliveryTime ?? null)) {
            $dataArray['saturdayDeliveryTime'] = $data->saturdayDeliveryTime;
        }
        if (array_key_exists('serviceRemarksText', get_object_vars($data)) && null !== ($data->serviceRemarksText ?? null)) {
            $dataArray['serviceRemarksText'] = $data->serviceRemarksText;
        }
        $dataArray['guaranteeIndicator'] = $data->guaranteeIndicator;
        $dataArray['totalTransitDays'] = $data->totalTransitDays;
        $dataArray['businessTransitDays'] = $data->businessTransitDays;
        $dataArray['restDaysCount'] = $data->restDaysCount;
        $dataArray['holidayCount'] = $data->holidayCount;
        $dataArray['delayCount'] = $data->delayCount;
        $dataArray['pickupDate'] = $data->pickupDate;
        $dataArray['pickupTime'] = $data->pickupTime;
        $dataArray['cstccutoffTime'] = $data->cstccutoffTime;
        if (array_key_exists('poddate', get_object_vars($data)) && null !== ($data->poddate ?? null)) {
            $dataArray['poddate'] = $data->poddate;
        }
        if (array_key_exists('poddays', get_object_vars($data)) && null !== ($data->poddays ?? null)) {
            $dataArray['poddays'] = $data->poddays;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\Services::class => false];
    }
}