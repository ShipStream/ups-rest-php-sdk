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
class PreNotificationPackageChemicalRecordNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PreNotificationPackageChemicalRecord::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PreNotificationPackageChemicalRecord::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PreNotificationPackageChemicalRecord();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ReportableQuantity', $data)) {
            $object->reportableQuantity = $data['ReportableQuantity'];
            unset($data['ReportableQuantity']);
        }
        if (\array_key_exists('ClassDivisionNumber', $data)) {
            $object->classDivisionNumber = $data['ClassDivisionNumber'];
            unset($data['ClassDivisionNumber']);
        }
        if (\array_key_exists('SubRiskClass', $data)) {
            $object->subRiskClass = $data['SubRiskClass'];
            unset($data['SubRiskClass']);
        }
        if (\array_key_exists('IDNumber', $data)) {
            $object->iDNumber = $data['IDNumber'];
            unset($data['IDNumber']);
        }
        if (\array_key_exists('PackagingGroupType', $data)) {
            $object->packagingGroupType = $data['PackagingGroupType'];
            unset($data['PackagingGroupType']);
        }
        if (\array_key_exists('Quantity', $data)) {
            $object->quantity = $data['Quantity'];
            unset($data['Quantity']);
        }
        if (\array_key_exists('UOM', $data)) {
            $object->uOM = $data['UOM'];
            unset($data['UOM']);
        }
        if (\array_key_exists('PackagingInstructionCode', $data)) {
            $object->packagingInstructionCode = $data['PackagingInstructionCode'];
            unset($data['PackagingInstructionCode']);
        }
        if (\array_key_exists('EmergencyPhone', $data)) {
            $object->emergencyPhone = $data['EmergencyPhone'];
            unset($data['EmergencyPhone']);
        }
        if (\array_key_exists('EmergencyContact', $data)) {
            $object->emergencyContact = $data['EmergencyContact'];
            unset($data['EmergencyContact']);
        }
        if (\array_key_exists('ProperShippingName', $data)) {
            $object->properShippingName = $data['ProperShippingName'];
            unset($data['ProperShippingName']);
        }
        if (\array_key_exists('TechnicalName', $data)) {
            $object->technicalName = $data['TechnicalName'];
            unset($data['TechnicalName']);
        }
        if (\array_key_exists('AdditionalDescription', $data)) {
            $object->additionalDescription = $data['AdditionalDescription'];
            unset($data['AdditionalDescription']);
        }
        if (\array_key_exists('PackagingType', $data)) {
            $object->packagingType = $data['PackagingType'];
            unset($data['PackagingType']);
        }
        if (\array_key_exists('HazardLabelRequired', $data)) {
            $object->hazardLabelRequired = $data['HazardLabelRequired'];
            unset($data['HazardLabelRequired']);
        }
        if (\array_key_exists('PackagingTypeQuantity', $data)) {
            $object->packagingTypeQuantity = $data['PackagingTypeQuantity'];
            unset($data['PackagingTypeQuantity']);
        }
        if (\array_key_exists('CommodityRegulatedLevelCode', $data)) {
            $object->commodityRegulatedLevelCode = $data['CommodityRegulatedLevelCode'];
            unset($data['CommodityRegulatedLevelCode']);
        }
        if (\array_key_exists('TransportCategory', $data)) {
            $object->transportCategory = $data['TransportCategory'];
            unset($data['TransportCategory']);
        }
        if (\array_key_exists('TunnelRestrictionCode', $data)) {
            $object->tunnelRestrictionCode = $data['TunnelRestrictionCode'];
            unset($data['TunnelRestrictionCode']);
        }
        if (\array_key_exists('QValue', $data)) {
            $object->qValue = $data['QValue'];
            unset($data['QValue']);
        }
        if (\array_key_exists('OverPackedIndicator', $data)) {
            $object->overPackedIndicator = $data['OverPackedIndicator'];
            unset($data['OverPackedIndicator']);
        }
        if (\array_key_exists('AllPackedInOneIndicator', $data)) {
            $object->allPackedInOneIndicator = $data['AllPackedInOneIndicator'];
            unset($data['AllPackedInOneIndicator']);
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
        if (array_key_exists('reportableQuantity', get_object_vars($data)) && null !== ($data->reportableQuantity ?? null)) {
            $dataArray['ReportableQuantity'] = $data->reportableQuantity;
        }
        if (array_key_exists('classDivisionNumber', get_object_vars($data)) && null !== ($data->classDivisionNumber ?? null)) {
            $dataArray['ClassDivisionNumber'] = $data->classDivisionNumber;
        }
        if (array_key_exists('subRiskClass', get_object_vars($data)) && null !== ($data->subRiskClass ?? null)) {
            $dataArray['SubRiskClass'] = $data->subRiskClass;
        }
        if (array_key_exists('iDNumber', get_object_vars($data)) && null !== ($data->iDNumber ?? null)) {
            $dataArray['IDNumber'] = $data->iDNumber;
        }
        if (array_key_exists('packagingGroupType', get_object_vars($data)) && null !== ($data->packagingGroupType ?? null)) {
            $dataArray['PackagingGroupType'] = $data->packagingGroupType;
        }
        if (array_key_exists('quantity', get_object_vars($data)) && null !== ($data->quantity ?? null)) {
            $dataArray['Quantity'] = $data->quantity;
        }
        if (array_key_exists('uOM', get_object_vars($data)) && null !== ($data->uOM ?? null)) {
            $dataArray['UOM'] = $data->uOM;
        }
        if (array_key_exists('packagingInstructionCode', get_object_vars($data)) && null !== ($data->packagingInstructionCode ?? null)) {
            $dataArray['PackagingInstructionCode'] = $data->packagingInstructionCode;
        }
        if (array_key_exists('emergencyPhone', get_object_vars($data)) && null !== ($data->emergencyPhone ?? null)) {
            $dataArray['EmergencyPhone'] = $data->emergencyPhone;
        }
        if (array_key_exists('emergencyContact', get_object_vars($data)) && null !== ($data->emergencyContact ?? null)) {
            $dataArray['EmergencyContact'] = $data->emergencyContact;
        }
        if (array_key_exists('properShippingName', get_object_vars($data)) && null !== ($data->properShippingName ?? null)) {
            $dataArray['ProperShippingName'] = $data->properShippingName;
        }
        if (array_key_exists('technicalName', get_object_vars($data)) && null !== ($data->technicalName ?? null)) {
            $dataArray['TechnicalName'] = $data->technicalName;
        }
        if (array_key_exists('additionalDescription', get_object_vars($data)) && null !== ($data->additionalDescription ?? null)) {
            $dataArray['AdditionalDescription'] = $data->additionalDescription;
        }
        if (array_key_exists('packagingType', get_object_vars($data)) && null !== ($data->packagingType ?? null)) {
            $dataArray['PackagingType'] = $data->packagingType;
        }
        if (array_key_exists('hazardLabelRequired', get_object_vars($data)) && null !== ($data->hazardLabelRequired ?? null)) {
            $dataArray['HazardLabelRequired'] = $data->hazardLabelRequired;
        }
        if (array_key_exists('packagingTypeQuantity', get_object_vars($data)) && null !== ($data->packagingTypeQuantity ?? null)) {
            $dataArray['PackagingTypeQuantity'] = $data->packagingTypeQuantity;
        }
        $dataArray['CommodityRegulatedLevelCode'] = $data->commodityRegulatedLevelCode;
        if (array_key_exists('transportCategory', get_object_vars($data)) && null !== ($data->transportCategory ?? null)) {
            $dataArray['TransportCategory'] = $data->transportCategory;
        }
        if (array_key_exists('tunnelRestrictionCode', get_object_vars($data)) && null !== ($data->tunnelRestrictionCode ?? null)) {
            $dataArray['TunnelRestrictionCode'] = $data->tunnelRestrictionCode;
        }
        if (array_key_exists('qValue', get_object_vars($data)) && null !== ($data->qValue ?? null)) {
            $dataArray['QValue'] = $data->qValue;
        }
        if (array_key_exists('overPackedIndicator', get_object_vars($data)) && null !== ($data->overPackedIndicator ?? null)) {
            $dataArray['OverPackedIndicator'] = $data->overPackedIndicator;
        }
        if (array_key_exists('allPackedInOneIndicator', get_object_vars($data)) && null !== ($data->allPackedInOneIndicator ?? null)) {
            $dataArray['AllPackedInOneIndicator'] = $data->allPackedInOneIndicator;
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
        return [\ShipStream\Ups\Api\Model\PreNotificationPackageChemicalRecord::class => false];
    }
}