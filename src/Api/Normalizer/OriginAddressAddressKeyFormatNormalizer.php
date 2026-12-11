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
class OriginAddressAddressKeyFormatNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\OriginAddressAddressKeyFormat::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\OriginAddressAddressKeyFormat::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\OriginAddressAddressKeyFormat();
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
        if (\array_key_exists('AddressLine', $data)) {
            $object->addressLine = $data['AddressLine'];
            unset($data['AddressLine']);
        }
        if (\array_key_exists('AddressLine2', $data)) {
            $object->addressLine2 = $data['AddressLine2'];
            unset($data['AddressLine2']);
        }
        if (\array_key_exists('AddressLine3', $data)) {
            $object->addressLine3 = $data['AddressLine3'];
            unset($data['AddressLine3']);
        }
        if (\array_key_exists('PoliticalDivision3', $data)) {
            $object->politicalDivision3 = $data['PoliticalDivision3'];
            unset($data['PoliticalDivision3']);
        }
        if (\array_key_exists('PoliticalDivision2', $data)) {
            $object->politicalDivision2 = $data['PoliticalDivision2'];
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
        if (\array_key_exists('PostcodeExtendedLow', $data)) {
            $object->postcodeExtendedLow = $data['PostcodeExtendedLow'];
            unset($data['PostcodeExtendedLow']);
        }
        if (\array_key_exists('CountryCode', $data)) {
            $object->countryCode = $data['CountryCode'];
            unset($data['CountryCode']);
        }
        if (\array_key_exists('SingleLineAddress', $data)) {
            $object->singleLineAddress = $data['SingleLineAddress'];
            unset($data['SingleLineAddress']);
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
        if (array_key_exists('consigneeName', get_object_vars($data)) && null !== ($data->consigneeName ?? null)) {
            $dataArray['ConsigneeName'] = $data->consigneeName;
        }
        $dataArray['AddressLine'] = $data->addressLine;
        if (array_key_exists('addressLine2', get_object_vars($data)) && null !== ($data->addressLine2 ?? null)) {
            $dataArray['AddressLine2'] = $data->addressLine2;
        }
        if (array_key_exists('addressLine3', get_object_vars($data)) && null !== ($data->addressLine3 ?? null)) {
            $dataArray['AddressLine3'] = $data->addressLine3;
        }
        if (array_key_exists('politicalDivision3', get_object_vars($data)) && null !== ($data->politicalDivision3 ?? null)) {
            $dataArray['PoliticalDivision3'] = $data->politicalDivision3;
        }
        $dataArray['PoliticalDivision2'] = $data->politicalDivision2;
        $dataArray['PoliticalDivision1'] = $data->politicalDivision1;
        $dataArray['PostcodePrimaryLow'] = $data->postcodePrimaryLow;
        if (array_key_exists('postcodeExtendedLow', get_object_vars($data)) && null !== ($data->postcodeExtendedLow ?? null)) {
            $dataArray['PostcodeExtendedLow'] = $data->postcodeExtendedLow;
        }
        $dataArray['CountryCode'] = $data->countryCode;
        if (array_key_exists('singleLineAddress', get_object_vars($data)) && null !== ($data->singleLineAddress ?? null)) {
            $dataArray['SingleLineAddress'] = $data->singleLineAddress;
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
        return [\ShipStream\Ups\Api\Model\OriginAddressAddressKeyFormat::class => false];
    }
}