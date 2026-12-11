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
class ShipmentChargeBillThirdPartyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentChargeBillThirdParty::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentChargeBillThirdParty::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentChargeBillThirdParty();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('AccountNumber', $data)) {
            $object->accountNumber = $data['AccountNumber'];
            unset($data['AccountNumber']);
        }
        if (\array_key_exists('CertifiedElectronicMail', $data)) {
            $object->certifiedElectronicMail = $data['CertifiedElectronicMail'];
            unset($data['CertifiedElectronicMail']);
        }
        if (\array_key_exists('InterchangeSystemCode', $data)) {
            $object->interchangeSystemCode = $data['InterchangeSystemCode'];
            unset($data['InterchangeSystemCode']);
        }
        if (\array_key_exists('Address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['Address'], \ShipStream\Ups\Api\Model\BillThirdPartyAddress::class, 'json', $context);
            unset($data['Address']);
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
        if (array_key_exists('accountNumber', get_object_vars($data)) && null !== ($data->accountNumber ?? null)) {
            $dataArray['AccountNumber'] = $data->accountNumber;
        }
        if (array_key_exists('certifiedElectronicMail', get_object_vars($data)) && null !== ($data->certifiedElectronicMail ?? null)) {
            $dataArray['CertifiedElectronicMail'] = $data->certifiedElectronicMail;
        }
        if (array_key_exists('interchangeSystemCode', get_object_vars($data)) && null !== ($data->interchangeSystemCode ?? null)) {
            $dataArray['InterchangeSystemCode'] = $data->interchangeSystemCode;
        }
        $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['Address'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ShipmentChargeBillThirdParty::class => false];
    }
}