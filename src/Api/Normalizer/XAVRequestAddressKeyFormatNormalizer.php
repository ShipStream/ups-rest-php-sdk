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
class XAVRequestAddressKeyFormatNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ConsigneeName', $data)) {
            $object->consigneeName = $data['ConsigneeName'];
            unset($data['ConsigneeName']);
        }
        if (\array_key_exists('AttentionName', $data)) {
            $object->attentionName = $data['AttentionName'];
            unset($data['AttentionName']);
        }
        if (\array_key_exists('AddressLine', $data)) {
            $values = [];
            foreach ($data['AddressLine'] as $value) {
                $values[] = $value;
            }
            $object->addressLine = $values;
            unset($data['AddressLine']);
        }
        if (\array_key_exists('Region', $data)) {
            $object->region = $data['Region'];
            unset($data['Region']);
        }
        if (\array_key_exists('PoliticalDivision2', $data) && $data['PoliticalDivision2'] !== null) {
            $object->politicalDivision2 = $data['PoliticalDivision2'];
            unset($data['PoliticalDivision2']);
        }
        elseif (\array_key_exists('PoliticalDivision2', $data)) {
            $object->politicalDivision2 = null;
            unset($data['PoliticalDivision2']);
        }
        if (\array_key_exists('PoliticalDivision1', $data)) {
            $object->politicalDivision1 = $data['PoliticalDivision1'];
            unset($data['PoliticalDivision1']);
        }
        if (\array_key_exists('PostcodePrimaryLow', $data)) {
            $object->postcodePrimaryLow = $data['PostcodePrimaryLow'];
            unset($data['PostcodePrimaryLow']);
        }
        if (\array_key_exists('PostcodeExtendedLow', $data) && $data['PostcodeExtendedLow'] !== null) {
            $object->postcodeExtendedLow = $data['PostcodeExtendedLow'];
            unset($data['PostcodeExtendedLow']);
        }
        elseif (\array_key_exists('PostcodeExtendedLow', $data)) {
            $object->postcodeExtendedLow = null;
            unset($data['PostcodeExtendedLow']);
        }
        if (\array_key_exists('Urbanization', $data)) {
            $object->urbanization = $data['Urbanization'];
            unset($data['Urbanization']);
        }
        if (\array_key_exists('CountryCode', $data)) {
            $object->countryCode = $data['CountryCode'];
            unset($data['CountryCode']);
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
        if (array_key_exists('consigneeName', get_object_vars($data)) && null !== ($data->consigneeName ?? null)) {
            $dataArray['ConsigneeName'] = $data->consigneeName;
        }
        if (array_key_exists('attentionName', get_object_vars($data)) && null !== ($data->attentionName ?? null)) {
            $dataArray['AttentionName'] = $data->attentionName;
        }
        if (array_key_exists('addressLine', get_object_vars($data)) && null !== ($data->addressLine ?? null)) {
            $values = [];
            foreach ($data->addressLine as $value) {
                $values[] = $value;
            }
            $dataArray['AddressLine'] = $values;
        }
        if (array_key_exists('region', get_object_vars($data)) && null !== ($data->region ?? null)) {
            $dataArray['Region'] = $data->region;
        }
        if (array_key_exists('politicalDivision2', get_object_vars($data)) && null !== ($data->politicalDivision2 ?? null)) {
            $dataArray['PoliticalDivision2'] = $data->politicalDivision2;
        }
        if (array_key_exists('politicalDivision1', get_object_vars($data)) && null !== ($data->politicalDivision1 ?? null)) {
            $dataArray['PoliticalDivision1'] = $data->politicalDivision1;
        }
        if (array_key_exists('postcodePrimaryLow', get_object_vars($data)) && null !== ($data->postcodePrimaryLow ?? null)) {
            $dataArray['PostcodePrimaryLow'] = $data->postcodePrimaryLow;
        }
        if (array_key_exists('postcodeExtendedLow', get_object_vars($data)) && null !== ($data->postcodeExtendedLow ?? null)) {
            $dataArray['PostcodeExtendedLow'] = $data->postcodeExtendedLow;
        }
        if (array_key_exists('urbanization', get_object_vars($data)) && null !== ($data->urbanization ?? null)) {
            $dataArray['Urbanization'] = $data->urbanization;
        }
        $dataArray['CountryCode'] = $data->countryCode;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat::class => false];
    }
}