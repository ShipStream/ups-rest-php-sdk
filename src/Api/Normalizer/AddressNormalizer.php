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
class AddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\Address::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\Address::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\Address();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('addressLine1', $data) && $data['addressLine1'] !== null) {
            $object->addressLine1 = $data['addressLine1'];
            unset($data['addressLine1']);
        }
        elseif (\array_key_exists('addressLine1', $data)) {
            $object->addressLine1 = null;
            unset($data['addressLine1']);
        }
        if (\array_key_exists('addressLine2', $data) && $data['addressLine2'] !== null) {
            $object->addressLine2 = $data['addressLine2'];
            unset($data['addressLine2']);
        }
        elseif (\array_key_exists('addressLine2', $data)) {
            $object->addressLine2 = null;
            unset($data['addressLine2']);
        }
        if (\array_key_exists('addressLine3', $data) && $data['addressLine3'] !== null) {
            $object->addressLine3 = $data['addressLine3'];
            unset($data['addressLine3']);
        }
        elseif (\array_key_exists('addressLine3', $data)) {
            $object->addressLine3 = null;
            unset($data['addressLine3']);
        }
        if (\array_key_exists('city', $data) && $data['city'] !== null) {
            $object->city = $data['city'];
            unset($data['city']);
        }
        elseif (\array_key_exists('city', $data)) {
            $object->city = null;
            unset($data['city']);
        }
        if (\array_key_exists('country', $data)) {
            $object->country = $data['country'];
            unset($data['country']);
        }
        if (\array_key_exists('countryCode', $data)) {
            $object->countryCode = $data['countryCode'];
            unset($data['countryCode']);
        }
        if (\array_key_exists('postalCode', $data) && $data['postalCode'] !== null) {
            $object->postalCode = $data['postalCode'];
            unset($data['postalCode']);
        }
        elseif (\array_key_exists('postalCode', $data)) {
            $object->postalCode = null;
            unset($data['postalCode']);
        }
        if (\array_key_exists('stateProvince', $data) && $data['stateProvince'] !== null) {
            $object->stateProvince = $data['stateProvince'];
            unset($data['stateProvince']);
        }
        elseif (\array_key_exists('stateProvince', $data)) {
            $object->stateProvince = null;
            unset($data['stateProvince']);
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
        if (array_key_exists('addressLine1', get_object_vars($data)) && null !== ($data->addressLine1 ?? null)) {
            $dataArray['addressLine1'] = $data->addressLine1;
        }
        if (array_key_exists('addressLine2', get_object_vars($data)) && null !== ($data->addressLine2 ?? null)) {
            $dataArray['addressLine2'] = $data->addressLine2;
        }
        if (array_key_exists('addressLine3', get_object_vars($data)) && null !== ($data->addressLine3 ?? null)) {
            $dataArray['addressLine3'] = $data->addressLine3;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $dataArray['city'] = $data->city;
        }
        if (array_key_exists('country', get_object_vars($data)) && null !== ($data->country ?? null)) {
            $dataArray['country'] = $data->country;
        }
        if (array_key_exists('countryCode', get_object_vars($data)) && null !== ($data->countryCode ?? null)) {
            $dataArray['countryCode'] = $data->countryCode;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $dataArray['postalCode'] = $data->postalCode;
        }
        if (array_key_exists('stateProvince', get_object_vars($data)) && null !== ($data->stateProvince ?? null)) {
            $dataArray['stateProvince'] = $data->stateProvince;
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
        return [\ShipStream\Ups\Api\Model\Address::class => false];
    }
}