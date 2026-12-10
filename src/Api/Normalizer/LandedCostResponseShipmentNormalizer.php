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
class LandedCostResponseShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LandedCostResponseShipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LandedCostResponseShipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LandedCostResponseShipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('totalBrokerageFees', $data) && \is_int($data['totalBrokerageFees'])) {
            $data['totalBrokerageFees'] = (float) $data['totalBrokerageFees'];
        }
        if (\array_key_exists('totalDuties', $data) && \is_int($data['totalDuties'])) {
            $data['totalDuties'] = (float) $data['totalDuties'];
        }
        if (\array_key_exists('totalCommodityLevelTaxesAndFees', $data) && \is_int($data['totalCommodityLevelTaxesAndFees'])) {
            $data['totalCommodityLevelTaxesAndFees'] = (float) $data['totalCommodityLevelTaxesAndFees'];
        }
        if (\array_key_exists('totalShipmentLevelTaxesAndFees', $data) && \is_int($data['totalShipmentLevelTaxesAndFees'])) {
            $data['totalShipmentLevelTaxesAndFees'] = (float) $data['totalShipmentLevelTaxesAndFees'];
        }
        if (\array_key_exists('totalVAT', $data) && \is_int($data['totalVAT'])) {
            $data['totalVAT'] = (float) $data['totalVAT'];
        }
        if (\array_key_exists('totalDutyAndTax', $data) && \is_int($data['totalDutyAndTax'])) {
            $data['totalDutyAndTax'] = (float) $data['totalDutyAndTax'];
        }
        if (\array_key_exists('grandTotal', $data) && \is_int($data['grandTotal'])) {
            $data['grandTotal'] = (float) $data['grandTotal'];
        }
        if (\array_key_exists('currencyCode', $data)) {
            $object->currencyCode = $data['currencyCode'];
            unset($data['currencyCode']);
        }
        if (\array_key_exists('importCountryCode', $data)) {
            $object->importCountryCode = $data['importCountryCode'];
            unset($data['importCountryCode']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('brokerageFeeItems', $data)) {
            $values = [];
            foreach ($data['brokerageFeeItems'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\BrokerageFeeItems::class, 'json', $context);
            }
            $object->brokerageFeeItems = $values;
            unset($data['brokerageFeeItems']);
        }
        if (\array_key_exists('totalBrokerageFees', $data)) {
            $object->totalBrokerageFees = $data['totalBrokerageFees'];
            unset($data['totalBrokerageFees']);
        }
        if (\array_key_exists('totalDuties', $data)) {
            $object->totalDuties = $data['totalDuties'];
            unset($data['totalDuties']);
        }
        if (\array_key_exists('totalCommodityLevelTaxesAndFees', $data)) {
            $object->totalCommodityLevelTaxesAndFees = $data['totalCommodityLevelTaxesAndFees'];
            unset($data['totalCommodityLevelTaxesAndFees']);
        }
        if (\array_key_exists('totalShipmentLevelTaxesAndFees', $data)) {
            $object->totalShipmentLevelTaxesAndFees = $data['totalShipmentLevelTaxesAndFees'];
            unset($data['totalShipmentLevelTaxesAndFees']);
        }
        if (\array_key_exists('totalVAT', $data)) {
            $object->totalVAT = $data['totalVAT'];
            unset($data['totalVAT']);
        }
        if (\array_key_exists('totalDutyAndTax', $data)) {
            $object->totalDutyAndTax = $data['totalDutyAndTax'];
            unset($data['totalDutyAndTax']);
        }
        if (\array_key_exists('grandTotal', $data)) {
            $object->grandTotal = $data['grandTotal'];
            unset($data['grandTotal']);
        }
        if (\array_key_exists('shipmentItems', $data)) {
            $values_1 = [];
            foreach ($data['shipmentItems'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ResponseShipmentItems::class, 'json', $context);
            }
            $object->shipmentItems = $values_1;
            unset($data['shipmentItems']);
        }
        if (\array_key_exists('transID', $data)) {
            $object->transID = $data['transID'];
            unset($data['transID']);
        }
        if (\array_key_exists('perfStats', $data)) {
            $object->perfStats = $this->denormalizer->denormalize($data['perfStats'], \ShipStream\Ups\Api\Model\LandedCostResponseShipmentPerfStats::class, 'json', $context);
            unset($data['perfStats']);
        }
        if (\array_key_exists('alVersion', $data)) {
            $object->alVersion = $data['alVersion'];
            unset($data['alVersion']);
        }
        if (\array_key_exists('errors', $data)) {
            $object->errors = $this->denormalizer->denormalize($data['errors'], \ShipStream\Ups\Api\Model\Errors::class, 'json', $context);
            unset($data['errors']);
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
        $dataArray['currencyCode'] = $data->currencyCode;
        $dataArray['importCountryCode'] = $data->importCountryCode;
        $dataArray['id'] = $data->id;
        $values = null;
        if (null !== $data->brokerageFeeItems) {
            $values = [];
            foreach ($data->brokerageFeeItems as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['brokerageFeeItems'] = $values;
        $dataArray['totalBrokerageFees'] = $data->totalBrokerageFees;
        $dataArray['totalDuties'] = $data->totalDuties;
        $dataArray['totalCommodityLevelTaxesAndFees'] = $data->totalCommodityLevelTaxesAndFees;
        $dataArray['totalShipmentLevelTaxesAndFees'] = $data->totalShipmentLevelTaxesAndFees;
        $dataArray['totalVAT'] = $data->totalVAT;
        $dataArray['totalDutyAndTax'] = $data->totalDutyAndTax;
        $dataArray['grandTotal'] = $data->grandTotal;
        $values_1 = null;
        if (null !== $data->shipmentItems) {
            $values_1 = [];
            foreach ($data->shipmentItems as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['shipmentItems'] = $values_1;
        if (array_key_exists('transID', get_object_vars($data)) && null !== ($data->transID ?? null)) {
            $dataArray['transID'] = $data->transID;
        }
        if (array_key_exists('perfStats', get_object_vars($data)) && null !== ($data->perfStats ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->perfStats, 'json', $context);
            $dataArray['perfStats'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('alVersion', get_object_vars($data)) && null !== ($data->alVersion ?? null)) {
            $dataArray['alVersion'] = $data->alVersion;
        }
        if (array_key_exists('errors', get_object_vars($data)) && null !== ($data->errors ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->errors, 'json', $context);
            $dataArray['errors'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\LandedCostResponseShipment::class => false];
    }
}