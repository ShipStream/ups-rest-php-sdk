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
class ShipperChargeCardNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipperChargeCard::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipperChargeCard::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipperChargeCard();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('CardHolderName', $data)) {
            $object->cardHolderName = $data['CardHolderName'];
            unset($data['CardHolderName']);
        }
        if (\array_key_exists('CardType', $data)) {
            $object->cardType = $data['CardType'];
            unset($data['CardType']);
        }
        if (\array_key_exists('CardNumber', $data)) {
            $object->cardNumber = $data['CardNumber'];
            unset($data['CardNumber']);
        }
        if (\array_key_exists('ExpirationDate', $data)) {
            $object->expirationDate = $data['ExpirationDate'];
            unset($data['ExpirationDate']);
        }
        if (\array_key_exists('SecurityCode', $data)) {
            $object->securityCode = $data['SecurityCode'];
            unset($data['SecurityCode']);
        }
        if (\array_key_exists('CardAddress', $data)) {
            $object->cardAddress = $this->denormalizer->denormalize($data['CardAddress'], \ShipStream\Ups\Api\Model\ChargeCardCardAddress::class, 'json', $context);
            unset($data['CardAddress']);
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
        if (array_key_exists('cardHolderName', get_object_vars($data)) && null !== ($data->cardHolderName ?? null)) {
            $dataArray['CardHolderName'] = $data->cardHolderName;
        }
        $dataArray['CardType'] = $data->cardType;
        $dataArray['CardNumber'] = $data->cardNumber;
        $dataArray['ExpirationDate'] = $data->expirationDate;
        $dataArray['SecurityCode'] = $data->securityCode;
        $normalized = $data->cardAddress === null ? null : $this->normalizer->normalize($data->cardAddress, 'json', $context);
        $dataArray['CardAddress'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ShipperChargeCard::class => false];
    }
}