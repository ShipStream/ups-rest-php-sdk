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
class InternationalFormsProductNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\InternationalFormsProduct::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\InternationalFormsProduct::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\InternationalFormsProduct();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Description', $data)) {
            $values = [];
            foreach ($data['Description'] as $value) {
                $values[] = $value;
            }
            $object->description = $values;
            unset($data['Description']);
        }
        if (\array_key_exists('Unit', $data)) {
            $object->unit = $this->denormalizer->denormalize($data['Unit'], \ShipStream\Ups\Api\Model\ProductUnit::class, 'json', $context);
            unset($data['Unit']);
        }
        if (\array_key_exists('CommodityCode', $data)) {
            $object->commodityCode = $data['CommodityCode'];
            unset($data['CommodityCode']);
        }
        if (\array_key_exists('PartNumber', $data)) {
            $object->partNumber = $data['PartNumber'];
            unset($data['PartNumber']);
        }
        if (\array_key_exists('OriginCountryCode', $data)) {
            $object->originCountryCode = $data['OriginCountryCode'];
            unset($data['OriginCountryCode']);
        }
        if (\array_key_exists('JointProductionIndicator', $data)) {
            $object->jointProductionIndicator = $data['JointProductionIndicator'];
            unset($data['JointProductionIndicator']);
        }
        if (\array_key_exists('NetCostCode', $data)) {
            $object->netCostCode = $data['NetCostCode'];
            unset($data['NetCostCode']);
        }
        if (\array_key_exists('NetCostDateRange', $data)) {
            $object->netCostDateRange = $this->denormalizer->denormalize($data['NetCostDateRange'], \ShipStream\Ups\Api\Model\ProductNetCostDateRange::class, 'json', $context);
            unset($data['NetCostDateRange']);
        }
        if (\array_key_exists('PreferenceCriteria', $data)) {
            $object->preferenceCriteria = $data['PreferenceCriteria'];
            unset($data['PreferenceCriteria']);
        }
        if (\array_key_exists('ProducerInfo', $data)) {
            $object->producerInfo = $data['ProducerInfo'];
            unset($data['ProducerInfo']);
        }
        if (\array_key_exists('MarksAndNumbers', $data)) {
            $object->marksAndNumbers = $data['MarksAndNumbers'];
            unset($data['MarksAndNumbers']);
        }
        if (\array_key_exists('NumberOfPackagesPerCommodity', $data)) {
            $object->numberOfPackagesPerCommodity = $data['NumberOfPackagesPerCommodity'];
            unset($data['NumberOfPackagesPerCommodity']);
        }
        if (\array_key_exists('ProductWeight', $data)) {
            $object->productWeight = $this->denormalizer->denormalize($data['ProductWeight'], \ShipStream\Ups\Api\Model\ProductProductWeight::class, 'json', $context);
            unset($data['ProductWeight']);
        }
        if (\array_key_exists('VehicleID', $data)) {
            $object->vehicleID = $data['VehicleID'];
            unset($data['VehicleID']);
        }
        if (\array_key_exists('ScheduleB', $data)) {
            $object->scheduleB = $this->denormalizer->denormalize($data['ScheduleB'], \ShipStream\Ups\Api\Model\ProductScheduleB::class, 'json', $context);
            unset($data['ScheduleB']);
        }
        if (\array_key_exists('ExportType', $data)) {
            $object->exportType = $data['ExportType'];
            unset($data['ExportType']);
        }
        if (\array_key_exists('SEDTotalValue', $data)) {
            $object->sEDTotalValue = $data['SEDTotalValue'];
            unset($data['SEDTotalValue']);
        }
        if (\array_key_exists('ExcludeFromForm', $data)) {
            $object->excludeFromForm = $this->denormalizer->denormalize($data['ExcludeFromForm'], \ShipStream\Ups\Api\Model\ProductExcludeFromForm::class, 'json', $context);
            unset($data['ExcludeFromForm']);
        }
        if (\array_key_exists('PackingListInfo', $data)) {
            $object->packingListInfo = $this->denormalizer->denormalize($data['PackingListInfo'], \ShipStream\Ups\Api\Model\ProductPackingListInfo::class, 'json', $context);
            unset($data['PackingListInfo']);
        }
        if (\array_key_exists('EEIInformation', $data)) {
            $object->eEIInformation = $this->denormalizer->denormalize($data['EEIInformation'], \ShipStream\Ups\Api\Model\ProductEEIInformation::class, 'json', $context);
            unset($data['EEIInformation']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = null;
        if (null !== $data->description) {
            $values = [];
            foreach ($data->description as $value) {
                $values[] = $value;
            }
        }
        $dataArray['Description'] = $values;
        if (array_key_exists('unit', get_object_vars($data)) && null !== ($data->unit ?? null)) {
            $normalized = $this->normalizer->normalize($data->unit, 'json', $context);
            $dataArray['Unit'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('commodityCode', get_object_vars($data)) && null !== ($data->commodityCode ?? null)) {
            $dataArray['CommodityCode'] = $data->commodityCode;
        }
        if (array_key_exists('partNumber', get_object_vars($data)) && null !== ($data->partNumber ?? null)) {
            $dataArray['PartNumber'] = $data->partNumber;
        }
        if (array_key_exists('originCountryCode', get_object_vars($data)) && null !== ($data->originCountryCode ?? null)) {
            $dataArray['OriginCountryCode'] = $data->originCountryCode;
        }
        if (array_key_exists('jointProductionIndicator', get_object_vars($data)) && null !== ($data->jointProductionIndicator ?? null)) {
            $dataArray['JointProductionIndicator'] = $data->jointProductionIndicator;
        }
        if (array_key_exists('netCostCode', get_object_vars($data)) && null !== ($data->netCostCode ?? null)) {
            $dataArray['NetCostCode'] = $data->netCostCode;
        }
        if (array_key_exists('netCostDateRange', get_object_vars($data)) && null !== ($data->netCostDateRange ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->netCostDateRange, 'json', $context);
            $dataArray['NetCostDateRange'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('preferenceCriteria', get_object_vars($data)) && null !== ($data->preferenceCriteria ?? null)) {
            $dataArray['PreferenceCriteria'] = $data->preferenceCriteria;
        }
        if (array_key_exists('producerInfo', get_object_vars($data)) && null !== ($data->producerInfo ?? null)) {
            $dataArray['ProducerInfo'] = $data->producerInfo;
        }
        if (array_key_exists('marksAndNumbers', get_object_vars($data)) && null !== ($data->marksAndNumbers ?? null)) {
            $dataArray['MarksAndNumbers'] = $data->marksAndNumbers;
        }
        if (array_key_exists('numberOfPackagesPerCommodity', get_object_vars($data)) && null !== ($data->numberOfPackagesPerCommodity ?? null)) {
            $dataArray['NumberOfPackagesPerCommodity'] = $data->numberOfPackagesPerCommodity;
        }
        if (array_key_exists('productWeight', get_object_vars($data)) && null !== ($data->productWeight ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->productWeight, 'json', $context);
            $dataArray['ProductWeight'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('vehicleID', get_object_vars($data)) && null !== ($data->vehicleID ?? null)) {
            $dataArray['VehicleID'] = $data->vehicleID;
        }
        if (array_key_exists('scheduleB', get_object_vars($data)) && null !== ($data->scheduleB ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->scheduleB, 'json', $context);
            $dataArray['ScheduleB'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('exportType', get_object_vars($data)) && null !== ($data->exportType ?? null)) {
            $dataArray['ExportType'] = $data->exportType;
        }
        if (array_key_exists('sEDTotalValue', get_object_vars($data)) && null !== ($data->sEDTotalValue ?? null)) {
            $dataArray['SEDTotalValue'] = $data->sEDTotalValue;
        }
        if (array_key_exists('excludeFromForm', get_object_vars($data)) && null !== ($data->excludeFromForm ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->excludeFromForm, 'json', $context);
            $dataArray['ExcludeFromForm'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('packingListInfo', get_object_vars($data)) && null !== ($data->packingListInfo ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->packingListInfo, 'json', $context);
            $dataArray['PackingListInfo'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('eEIInformation', get_object_vars($data)) && null !== ($data->eEIInformation ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->eEIInformation, 'json', $context);
            $dataArray['EEIInformation'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\InternationalFormsProduct::class => false];
    }
}