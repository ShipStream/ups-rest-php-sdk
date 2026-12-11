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
class ManifestShipToNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ManifestShipTo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ManifestShipTo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ManifestShipTo();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ShipperAssignedIdentificationNumber', $data)) {
            $object->shipperAssignedIdentificationNumber = $data['ShipperAssignedIdentificationNumber'];
            unset($data['ShipperAssignedIdentificationNumber']);
        }
        if (\array_key_exists('CompanyName', $data)) {
            $object->companyName = $data['CompanyName'];
            unset($data['CompanyName']);
        }
        if (\array_key_exists('AttentionName', $data)) {
            $object->attentionName = $data['AttentionName'];
            unset($data['AttentionName']);
        }
        if (\array_key_exists('PhoneNumber', $data)) {
            $object->phoneNumber = $data['PhoneNumber'];
            unset($data['PhoneNumber']);
        }
        if (\array_key_exists('TaxIdentificationNumber', $data)) {
            $object->taxIdentificationNumber = $data['TaxIdentificationNumber'];
            unset($data['TaxIdentificationNumber']);
        }
        if (\array_key_exists('FaxNumber', $data)) {
            $object->faxNumber = $data['FaxNumber'];
            unset($data['FaxNumber']);
        }
        if (\array_key_exists('EMailAddress', $data)) {
            $object->eMailAddress = $data['EMailAddress'];
            unset($data['EMailAddress']);
        }
        if (\array_key_exists('Address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['Address'], \ShipStream\Ups\Api\Model\ManifestShipToAddress::class, 'json', $context);
            unset($data['Address']);
        }
        if (\array_key_exists('LocationID', $data)) {
            $object->locationID = $data['LocationID'];
            unset($data['LocationID']);
        }
        if (\array_key_exists('ReceivingAddressName', $data)) {
            $object->receivingAddressName = $data['ReceivingAddressName'];
            unset($data['ReceivingAddressName']);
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
        if (array_key_exists('shipperAssignedIdentificationNumber', get_object_vars($data)) && null !== ($data->shipperAssignedIdentificationNumber ?? null)) {
            $dataArray['ShipperAssignedIdentificationNumber'] = $data->shipperAssignedIdentificationNumber;
        }
        if (array_key_exists('companyName', get_object_vars($data)) && null !== ($data->companyName ?? null)) {
            $dataArray['CompanyName'] = $data->companyName;
        }
        if (array_key_exists('attentionName', get_object_vars($data)) && null !== ($data->attentionName ?? null)) {
            $dataArray['AttentionName'] = $data->attentionName;
        }
        if (array_key_exists('phoneNumber', get_object_vars($data)) && null !== ($data->phoneNumber ?? null)) {
            $dataArray['PhoneNumber'] = $data->phoneNumber;
        }
        if (array_key_exists('taxIdentificationNumber', get_object_vars($data)) && null !== ($data->taxIdentificationNumber ?? null)) {
            $dataArray['TaxIdentificationNumber'] = $data->taxIdentificationNumber;
        }
        if (array_key_exists('faxNumber', get_object_vars($data)) && null !== ($data->faxNumber ?? null)) {
            $dataArray['FaxNumber'] = $data->faxNumber;
        }
        if (array_key_exists('eMailAddress', get_object_vars($data)) && null !== ($data->eMailAddress ?? null)) {
            $dataArray['EMailAddress'] = $data->eMailAddress;
        }
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $normalized = $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['Address'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('locationID', get_object_vars($data)) && null !== ($data->locationID ?? null)) {
            $dataArray['LocationID'] = $data->locationID;
        }
        if (array_key_exists('receivingAddressName', get_object_vars($data)) && null !== ($data->receivingAddressName ?? null)) {
            $dataArray['ReceivingAddressName'] = $data->receivingAddressName;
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
        return [\ShipStream\Ups\Api\Model\ManifestShipTo::class => false];
    }
}