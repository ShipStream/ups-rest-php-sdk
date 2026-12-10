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
class AccessPointSearchExcludeFromResultNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\AccessPointSearchExcludeFromResult::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\AccessPointSearchExcludeFromResult::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\AccessPointSearchExcludeFromResult();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('BusinessClassificationCode', $data)) {
            $values = [];
            foreach ($data['BusinessClassificationCode'] as $value) {
                $values[] = $value;
            }
            $object->businessClassificationCode = $values;
            unset($data['BusinessClassificationCode']);
        }
        if (\array_key_exists('BusinessName', $data)) {
            $object->businessName = $data['BusinessName'];
            unset($data['BusinessName']);
        }
        if (\array_key_exists('Radius', $data)) {
            $object->radius = $data['Radius'];
            unset($data['Radius']);
        }
        if (\array_key_exists('PostalCodeList', $data)) {
            $object->postalCodeList = $this->denormalizer->denormalize($data['PostalCodeList'], \ShipStream\Ups\Api\Model\ExcludeFromResultPostalCodeList::class, 'json', $context);
            unset($data['PostalCodeList']);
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
        if (array_key_exists('businessClassificationCode', get_object_vars($data)) && null !== ($data->businessClassificationCode ?? null)) {
            $values = [];
            foreach ($data->businessClassificationCode as $value) {
                $values[] = $value;
            }
            $dataArray['BusinessClassificationCode'] = $values;
        }
        if (array_key_exists('businessName', get_object_vars($data)) && null !== ($data->businessName ?? null)) {
            $dataArray['BusinessName'] = $data->businessName;
        }
        if (array_key_exists('radius', get_object_vars($data)) && null !== ($data->radius ?? null)) {
            $dataArray['Radius'] = $data->radius;
        }
        if (array_key_exists('postalCodeList', get_object_vars($data)) && null !== ($data->postalCodeList ?? null)) {
            $normalized = $this->normalizer->normalize($data->postalCodeList, 'json', $context);
            $dataArray['PostalCodeList'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\AccessPointSearchExcludeFromResult::class => false];
    }
}