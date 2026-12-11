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
class ShipmentShipFromNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentShipFrom::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentShipFrom::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentShipFrom();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
            unset($data['Name']);
        }
        if (\array_key_exists('AttentionName', $data)) {
            $object->attentionName = $data['AttentionName'];
            unset($data['AttentionName']);
        }
        if (\array_key_exists('CompanyDisplayableName', $data)) {
            $object->companyDisplayableName = $data['CompanyDisplayableName'];
            unset($data['CompanyDisplayableName']);
        }
        if (\array_key_exists('TaxIdentificationNumber', $data)) {
            $object->taxIdentificationNumber = $data['TaxIdentificationNumber'];
            unset($data['TaxIdentificationNumber']);
        }
        if (\array_key_exists('TaxIDType', $data)) {
            $object->taxIDType = $this->denormalizer->denormalize($data['TaxIDType'], \ShipStream\Ups\Api\Model\ShipFromTaxIDType::class, 'json', $context);
            unset($data['TaxIDType']);
        }
        if (\array_key_exists('Phone', $data)) {
            $object->phone = $this->denormalizer->denormalize($data['Phone'], \ShipStream\Ups\Api\Model\ShipFromPhone::class, 'json', $context);
            unset($data['Phone']);
        }
        if (\array_key_exists('FaxNumber', $data)) {
            $object->faxNumber = $data['FaxNumber'];
            unset($data['FaxNumber']);
        }
        if (\array_key_exists('Address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['Address'], \ShipStream\Ups\Api\Model\ShipFromAddress::class, 'json', $context);
            unset($data['Address']);
        }
        if (\array_key_exists('VendorInfo', $data)) {
            $object->vendorInfo = $this->denormalizer->denormalize($data['VendorInfo'], \ShipStream\Ups\Api\Model\ShipFromVendorInfo::class, 'json', $context);
            unset($data['VendorInfo']);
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
        $dataArray['Name'] = $data->name;
        if (array_key_exists('attentionName', get_object_vars($data)) && null !== ($data->attentionName ?? null)) {
            $dataArray['AttentionName'] = $data->attentionName;
        }
        if (array_key_exists('companyDisplayableName', get_object_vars($data)) && null !== ($data->companyDisplayableName ?? null)) {
            $dataArray['CompanyDisplayableName'] = $data->companyDisplayableName;
        }
        if (array_key_exists('taxIdentificationNumber', get_object_vars($data)) && null !== ($data->taxIdentificationNumber ?? null)) {
            $dataArray['TaxIdentificationNumber'] = $data->taxIdentificationNumber;
        }
        if (array_key_exists('taxIDType', get_object_vars($data)) && null !== ($data->taxIDType ?? null)) {
            $normalized = $this->normalizer->normalize($data->taxIDType, 'json', $context);
            $dataArray['TaxIDType'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('phone', get_object_vars($data)) && null !== ($data->phone ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->phone, 'json', $context);
            $dataArray['Phone'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('faxNumber', get_object_vars($data)) && null !== ($data->faxNumber ?? null)) {
            $dataArray['FaxNumber'] = $data->faxNumber;
        }
        $normalized_2 = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['Address'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (array_key_exists('vendorInfo', get_object_vars($data)) && null !== ($data->vendorInfo ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->vendorInfo, 'json', $context);
            $dataArray['VendorInfo'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\ShipmentShipFrom::class => false];
    }
}