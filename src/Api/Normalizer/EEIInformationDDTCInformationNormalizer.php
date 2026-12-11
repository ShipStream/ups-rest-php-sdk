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
class EEIInformationDDTCInformationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\EEIInformationDDTCInformation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\EEIInformationDDTCInformation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\EEIInformationDDTCInformation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ITARExemptionNumber', $data)) {
            $object->iTARExemptionNumber = $data['ITARExemptionNumber'];
            unset($data['ITARExemptionNumber']);
        }
        if (\array_key_exists('USMLCategoryCode', $data)) {
            $object->uSMLCategoryCode = $data['USMLCategoryCode'];
            unset($data['USMLCategoryCode']);
        }
        if (\array_key_exists('EligiblePartyIndicator', $data)) {
            $object->eligiblePartyIndicator = $data['EligiblePartyIndicator'];
            unset($data['EligiblePartyIndicator']);
        }
        if (\array_key_exists('RegistrationNumber', $data)) {
            $object->registrationNumber = $data['RegistrationNumber'];
            unset($data['RegistrationNumber']);
        }
        if (\array_key_exists('Quantity', $data)) {
            $object->quantity = $data['Quantity'];
            unset($data['Quantity']);
        }
        if (\array_key_exists('UnitOfMeasurement', $data)) {
            $object->unitOfMeasurement = $this->denormalizer->denormalize($data['UnitOfMeasurement'], \ShipStream\Ups\Api\Model\DDTCInformationUnitOfMeasurement::class, 'json', $context);
            unset($data['UnitOfMeasurement']);
        }
        if (\array_key_exists('SignificantMilitaryEquipmentIndicator', $data)) {
            $object->significantMilitaryEquipmentIndicator = $data['SignificantMilitaryEquipmentIndicator'];
            unset($data['SignificantMilitaryEquipmentIndicator']);
        }
        if (\array_key_exists('ACMNumber', $data)) {
            $object->aCMNumber = $data['ACMNumber'];
            unset($data['ACMNumber']);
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
        if (array_key_exists('iTARExemptionNumber', get_object_vars($data)) && null !== ($data->iTARExemptionNumber ?? null)) {
            $dataArray['ITARExemptionNumber'] = $data->iTARExemptionNumber;
        }
        if (array_key_exists('uSMLCategoryCode', get_object_vars($data)) && null !== ($data->uSMLCategoryCode ?? null)) {
            $dataArray['USMLCategoryCode'] = $data->uSMLCategoryCode;
        }
        if (array_key_exists('eligiblePartyIndicator', get_object_vars($data)) && null !== ($data->eligiblePartyIndicator ?? null)) {
            $dataArray['EligiblePartyIndicator'] = $data->eligiblePartyIndicator;
        }
        if (array_key_exists('registrationNumber', get_object_vars($data)) && null !== ($data->registrationNumber ?? null)) {
            $dataArray['RegistrationNumber'] = $data->registrationNumber;
        }
        if (array_key_exists('quantity', get_object_vars($data)) && null !== ($data->quantity ?? null)) {
            $dataArray['Quantity'] = $data->quantity;
        }
        if (array_key_exists('unitOfMeasurement', get_object_vars($data)) && null !== ($data->unitOfMeasurement ?? null)) {
            $normalized = $this->normalizer->normalize($data->unitOfMeasurement, 'json', $context);
            $dataArray['UnitOfMeasurement'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('significantMilitaryEquipmentIndicator', get_object_vars($data)) && null !== ($data->significantMilitaryEquipmentIndicator ?? null)) {
            $dataArray['SignificantMilitaryEquipmentIndicator'] = $data->significantMilitaryEquipmentIndicator;
        }
        if (array_key_exists('aCMNumber', get_object_vars($data)) && null !== ($data->aCMNumber ?? null)) {
            $dataArray['ACMNumber'] = $data->aCMNumber;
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
        return [\ShipStream\Ups\Api\Model\EEIInformationDDTCInformation::class => false];
    }
}