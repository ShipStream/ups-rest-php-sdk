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
class ResponseShipmentItemsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ResponseShipmentItems::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ResponseShipmentItems::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ResponseShipmentItems();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('commodityDuty', $data) && \is_int($data['commodityDuty'])) {
            $data['commodityDuty'] = (float) $data['commodityDuty'];
        }
        if (\array_key_exists('totalCommodityTaxAndFee', $data) && \is_int($data['totalCommodityTaxAndFee'])) {
            $data['totalCommodityTaxAndFee'] = (float) $data['totalCommodityTaxAndFee'];
        }
        if (\array_key_exists('commodityVAT', $data) && \is_int($data['commodityVAT'])) {
            $data['commodityVAT'] = (float) $data['commodityVAT'];
        }
        if (\array_key_exists('totalCommodityDutyAndTax', $data) && \is_int($data['totalCommodityDutyAndTax'])) {
            $data['totalCommodityDutyAndTax'] = (float) $data['totalCommodityDutyAndTax'];
        }
        if (\array_key_exists('isCalculable', $data) && \is_int($data['isCalculable'])) {
            $data['isCalculable'] = (bool) $data['isCalculable'];
        }
        if (\array_key_exists('commodityID', $data)) {
            $object->commodityID = $data['commodityID'];
            unset($data['commodityID']);
        }
        if (\array_key_exists('hsCode', $data)) {
            $object->hsCode = $data['hsCode'];
            unset($data['hsCode']);
        }
        if (\array_key_exists('commodityDuty', $data)) {
            $object->commodityDuty = $data['commodityDuty'];
            unset($data['commodityDuty']);
        }
        if (\array_key_exists('totalCommodityTaxAndFee', $data)) {
            $object->totalCommodityTaxAndFee = $data['totalCommodityTaxAndFee'];
            unset($data['totalCommodityTaxAndFee']);
        }
        if (\array_key_exists('commodityVAT', $data)) {
            $object->commodityVAT = $data['commodityVAT'];
            unset($data['commodityVAT']);
        }
        if (\array_key_exists('totalCommodityDutyAndTax', $data)) {
            $object->totalCommodityDutyAndTax = $data['totalCommodityDutyAndTax'];
            unset($data['totalCommodityDutyAndTax']);
        }
        if (\array_key_exists('commodityCurrencyCode', $data)) {
            $object->commodityCurrencyCode = $data['commodityCurrencyCode'];
            unset($data['commodityCurrencyCode']);
        }
        if (\array_key_exists('isCalculable', $data)) {
            $object->isCalculable = $data['isCalculable'];
            unset($data['isCalculable']);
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
        $dataArray['commodityID'] = $data->commodityID;
        $dataArray['hsCode'] = $data->hsCode;
        $dataArray['commodityDuty'] = $data->commodityDuty;
        if (array_key_exists('totalCommodityTaxAndFee', get_object_vars($data)) && null !== ($data->totalCommodityTaxAndFee ?? null)) {
            $dataArray['totalCommodityTaxAndFee'] = $data->totalCommodityTaxAndFee;
        }
        $dataArray['commodityVAT'] = $data->commodityVAT;
        $dataArray['totalCommodityDutyAndTax'] = $data->totalCommodityDutyAndTax;
        $dataArray['commodityCurrencyCode'] = $data->commodityCurrencyCode;
        $dataArray['isCalculable'] = $data->isCalculable;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ResponseShipmentItems::class => false];
    }
}