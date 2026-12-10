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
class BillShipperCreditCardNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\BillShipperCreditCard::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\BillShipperCreditCard::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\BillShipperCreditCard();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Type', $data)) {
            $object->type = $data['Type'];
            unset($data['Type']);
        }
        if (\array_key_exists('Number', $data)) {
            $object->number = $data['Number'];
            unset($data['Number']);
        }
        if (\array_key_exists('ExpirationDate', $data)) {
            $object->expirationDate = $data['ExpirationDate'];
            unset($data['ExpirationDate']);
        }
        if (\array_key_exists('SecurityCode', $data)) {
            $object->securityCode = $data['SecurityCode'];
            unset($data['SecurityCode']);
        }
        if (\array_key_exists('Address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['Address'], \ShipStream\Ups\Api\Model\CreditCardAddress::class, 'json', $context);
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
        $dataArray['Type'] = $data->type;
        $dataArray['Number'] = $data->number;
        $dataArray['ExpirationDate'] = $data->expirationDate;
        $dataArray['SecurityCode'] = $data->securityCode;
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $normalized = $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['Address'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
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
        return [\ShipStream\Ups\Api\Model\BillShipperCreditCard::class => false];
    }
}