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
class ContactsSoldToNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ContactsSoldTo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ContactsSoldTo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ContactsSoldTo();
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
        if (\array_key_exists('TaxIdentificationNumber', $data)) {
            $object->taxIdentificationNumber = $data['TaxIdentificationNumber'];
            unset($data['TaxIdentificationNumber']);
        }
        if (\array_key_exists('Phone', $data)) {
            $object->phone = $this->denormalizer->denormalize($data['Phone'], \ShipStream\Ups\Api\Model\SoldToPhone::class, 'json', $context);
            unset($data['Phone']);
        }
        if (\array_key_exists('Option', $data)) {
            $object->option = $data['Option'];
            unset($data['Option']);
        }
        if (\array_key_exists('Address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['Address'], \ShipStream\Ups\Api\Model\SoldToAddress::class, 'json', $context);
            unset($data['Address']);
        }
        if (\array_key_exists('EMailAddress', $data)) {
            $object->eMailAddress = $data['EMailAddress'];
            unset($data['EMailAddress']);
        }
        if (\array_key_exists('AccountNumber', $data)) {
            $object->accountNumber = $data['AccountNumber'];
            unset($data['AccountNumber']);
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
        $dataArray['AttentionName'] = $data->attentionName;
        if (array_key_exists('taxIdentificationNumber', get_object_vars($data)) && null !== ($data->taxIdentificationNumber ?? null)) {
            $dataArray['TaxIdentificationNumber'] = $data->taxIdentificationNumber;
        }
        if (array_key_exists('phone', get_object_vars($data)) && null !== ($data->phone ?? null)) {
            $normalized = $this->normalizer->normalize($data->phone, 'json', $context);
            $dataArray['Phone'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('option', get_object_vars($data)) && null !== ($data->option ?? null)) {
            $dataArray['Option'] = $data->option;
        }
        $normalized_1 = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['Address'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('eMailAddress', get_object_vars($data)) && null !== ($data->eMailAddress ?? null)) {
            $dataArray['EMailAddress'] = $data->eMailAddress;
        }
        if (array_key_exists('accountNumber', get_object_vars($data)) && null !== ($data->accountNumber ?? null)) {
            $dataArray['AccountNumber'] = $data->accountNumber;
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
        return [\ShipStream\Ups\Api\Model\ContactsSoldTo::class => false];
    }
}