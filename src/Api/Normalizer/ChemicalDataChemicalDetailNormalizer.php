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
class ChemicalDataChemicalDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ChemicalDataChemicalDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ChemicalDataChemicalDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ChemicalDataChemicalDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('RegulationSet', $data)) {
            $object->regulationSet = $data['RegulationSet'];
            unset($data['RegulationSet']);
        }
        if (\array_key_exists('IDNumber', $data)) {
            $object->iDNumber = $data['IDNumber'];
            unset($data['IDNumber']);
        }
        if (\array_key_exists('HazardousMaterialsDescription', $data)) {
            $object->hazardousMaterialsDescription = $data['HazardousMaterialsDescription'];
            unset($data['HazardousMaterialsDescription']);
        }
        if (\array_key_exists('ClassDivisionNumber', $data)) {
            $object->classDivisionNumber = $data['ClassDivisionNumber'];
            unset($data['ClassDivisionNumber']);
        }
        if (\array_key_exists('SubRiskClass', $data)) {
            $object->subRiskClass = $data['SubRiskClass'];
            unset($data['SubRiskClass']);
        }
        if (\array_key_exists('PackagingGroupType', $data)) {
            $object->packagingGroupType = $data['PackagingGroupType'];
            unset($data['PackagingGroupType']);
        }
        if (\array_key_exists('SpecialPermit', $data)) {
            $object->specialPermit = $data['SpecialPermit'];
            unset($data['SpecialPermit']);
        }
        if (\array_key_exists('TechnicalNameRequiredIndicator', $data)) {
            $object->technicalNameRequiredIndicator = $data['TechnicalNameRequiredIndicator'];
            unset($data['TechnicalNameRequiredIndicator']);
        }
        if (\array_key_exists('AdditionalShippingInformationRequiredIndicator', $data)) {
            $object->additionalShippingInformationRequiredIndicator = $data['AdditionalShippingInformationRequiredIndicator'];
            unset($data['AdditionalShippingInformationRequiredIndicator']);
        }
        if (\array_key_exists('TunnelRestrictionCode', $data)) {
            $object->tunnelRestrictionCode = $data['TunnelRestrictionCode'];
            unset($data['TunnelRestrictionCode']);
        }
        if (\array_key_exists('TransportCategory', $data)) {
            $object->transportCategory = $data['TransportCategory'];
            unset($data['TransportCategory']);
        }
        if (\array_key_exists('TransportMultiplierQuantity', $data)) {
            $object->transportMultiplierQuantity = $data['TransportMultiplierQuantity'];
            unset($data['TransportMultiplierQuantity']);
        }
        if (\array_key_exists('ChannelTunnelAcceptedIndicator', $data)) {
            $object->channelTunnelAcceptedIndicator = $data['ChannelTunnelAcceptedIndicator'];
            unset($data['ChannelTunnelAcceptedIndicator']);
        }
        if (\array_key_exists('ChemicalType', $data)) {
            $object->chemicalType = $data['ChemicalType'];
            unset($data['ChemicalType']);
        }
        if (\array_key_exists('CAToUSShipmentAllowedIndicator', $data)) {
            $object->cAToUSShipmentAllowedIndicator = $data['CAToUSShipmentAllowedIndicator'];
            unset($data['CAToUSShipmentAllowedIndicator']);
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
        if (array_key_exists('regulationSet', get_object_vars($data)) && null !== ($data->regulationSet ?? null)) {
            $dataArray['RegulationSet'] = $data->regulationSet;
        }
        if (array_key_exists('iDNumber', get_object_vars($data)) && null !== ($data->iDNumber ?? null)) {
            $dataArray['IDNumber'] = $data->iDNumber;
        }
        if (array_key_exists('hazardousMaterialsDescription', get_object_vars($data)) && null !== ($data->hazardousMaterialsDescription ?? null)) {
            $dataArray['HazardousMaterialsDescription'] = $data->hazardousMaterialsDescription;
        }
        if (array_key_exists('classDivisionNumber', get_object_vars($data)) && null !== ($data->classDivisionNumber ?? null)) {
            $dataArray['ClassDivisionNumber'] = $data->classDivisionNumber;
        }
        if (array_key_exists('subRiskClass', get_object_vars($data)) && null !== ($data->subRiskClass ?? null)) {
            $dataArray['SubRiskClass'] = $data->subRiskClass;
        }
        if (array_key_exists('packagingGroupType', get_object_vars($data)) && null !== ($data->packagingGroupType ?? null)) {
            $dataArray['PackagingGroupType'] = $data->packagingGroupType;
        }
        if (array_key_exists('specialPermit', get_object_vars($data)) && null !== ($data->specialPermit ?? null)) {
            $dataArray['SpecialPermit'] = $data->specialPermit;
        }
        if (array_key_exists('technicalNameRequiredIndicator', get_object_vars($data)) && null !== ($data->technicalNameRequiredIndicator ?? null)) {
            $dataArray['TechnicalNameRequiredIndicator'] = $data->technicalNameRequiredIndicator;
        }
        if (array_key_exists('additionalShippingInformationRequiredIndicator', get_object_vars($data)) && null !== ($data->additionalShippingInformationRequiredIndicator ?? null)) {
            $dataArray['AdditionalShippingInformationRequiredIndicator'] = $data->additionalShippingInformationRequiredIndicator;
        }
        if (array_key_exists('tunnelRestrictionCode', get_object_vars($data)) && null !== ($data->tunnelRestrictionCode ?? null)) {
            $dataArray['TunnelRestrictionCode'] = $data->tunnelRestrictionCode;
        }
        if (array_key_exists('transportCategory', get_object_vars($data)) && null !== ($data->transportCategory ?? null)) {
            $dataArray['TransportCategory'] = $data->transportCategory;
        }
        if (array_key_exists('transportMultiplierQuantity', get_object_vars($data)) && null !== ($data->transportMultiplierQuantity ?? null)) {
            $dataArray['TransportMultiplierQuantity'] = $data->transportMultiplierQuantity;
        }
        if (array_key_exists('channelTunnelAcceptedIndicator', get_object_vars($data)) && null !== ($data->channelTunnelAcceptedIndicator ?? null)) {
            $dataArray['ChannelTunnelAcceptedIndicator'] = $data->channelTunnelAcceptedIndicator;
        }
        if (array_key_exists('chemicalType', get_object_vars($data)) && null !== ($data->chemicalType ?? null)) {
            $dataArray['ChemicalType'] = $data->chemicalType;
        }
        if (array_key_exists('cAToUSShipmentAllowedIndicator', get_object_vars($data)) && null !== ($data->cAToUSShipmentAllowedIndicator ?? null)) {
            $dataArray['CAToUSShipmentAllowedIndicator'] = $data->cAToUSShipmentAllowedIndicator;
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
        return [\ShipStream\Ups\Api\Model\ChemicalDataChemicalDetail::class => false];
    }
}