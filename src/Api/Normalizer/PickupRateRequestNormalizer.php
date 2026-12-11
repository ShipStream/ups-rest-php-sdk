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
class PickupRateRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupRateRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupRateRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupRateRequest();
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
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\PickupRateRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('ShipperAccount', $data)) {
            $object->shipperAccount = $this->denormalizer->denormalize($data['ShipperAccount'], \ShipStream\Ups\Api\Model\PickupRateRequestShipperAccount::class, 'json', $context);
            unset($data['ShipperAccount']);
        }
        if (\array_key_exists('PickupAddress', $data)) {
            $object->pickupAddress = $this->denormalizer->denormalize($data['PickupAddress'], \ShipStream\Ups\Api\Model\PickupRateRequestPickupAddress::class, 'json', $context);
            unset($data['PickupAddress']);
        }
        if (\array_key_exists('AlternateAddressIndicator', $data)) {
            $object->alternateAddressIndicator = $data['AlternateAddressIndicator'];
            unset($data['AlternateAddressIndicator']);
        }
        if (\array_key_exists('ServiceDateOption', $data)) {
            $object->serviceDateOption = $data['ServiceDateOption'];
            unset($data['ServiceDateOption']);
        }
        if (\array_key_exists('PickupDateInfo', $data)) {
            $object->pickupDateInfo = $this->denormalizer->denormalize($data['PickupDateInfo'], \ShipStream\Ups\Api\Model\PickupRateRequestPickupDateInfo::class, 'json', $context);
            unset($data['PickupDateInfo']);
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
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('shipperAccount', get_object_vars($data)) && null !== ($data->shipperAccount ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->shipperAccount, 'json', $context);
            $dataArray['ShipperAccount'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $normalized_2 = $data->pickupAddress === null ? null : $this->normalizer->normalize($data->pickupAddress, 'json', $context);
        $dataArray['PickupAddress'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $dataArray['AlternateAddressIndicator'] = $data->alternateAddressIndicator;
        $dataArray['ServiceDateOption'] = $data->serviceDateOption;
        if (array_key_exists('pickupDateInfo', get_object_vars($data)) && null !== ($data->pickupDateInfo ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->pickupDateInfo, 'json', $context);
            $dataArray['PickupDateInfo'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('rateChartType', get_object_vars($data)) && null !== ($data->rateChartType ?? null)) {
            $dataArray['RateChartType'] = $data->rateChartType;
        }
        if (array_key_exists('taxInformationIndicator', get_object_vars($data)) && null !== ($data->taxInformationIndicator ?? null)) {
            $dataArray['TaxInformationIndicator'] = $data->taxInformationIndicator;
        }
        if (array_key_exists('userLevelDiscountIndicator', get_object_vars($data)) && null !== ($data->userLevelDiscountIndicator ?? null)) {
            $dataArray['UserLevelDiscountIndicator'] = $data->userLevelDiscountIndicator;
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
        return [\ShipStream\Ups\Api\Model\PickupRateRequest::class => false];
    }
}