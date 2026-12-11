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
class LocatorRequestOriginAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocatorRequestOriginAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocatorRequestOriginAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocatorRequestOriginAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Geocode', $data)) {
            $object->geocode = $this->denormalizer->denormalize($data['Geocode'], \ShipStream\Ups\Api\Model\OriginAddressGeocode::class, 'json', $context);
            unset($data['Geocode']);
        }
        if (\array_key_exists('AddressKeyFormat', $data)) {
            $object->addressKeyFormat = $this->denormalizer->denormalize($data['AddressKeyFormat'], \ShipStream\Ups\Api\Model\OriginAddressAddressKeyFormat::class, 'json', $context);
            unset($data['AddressKeyFormat']);
        }
        if (\array_key_exists('MaximumListSize', $data)) {
            $object->maximumListSize = $data['MaximumListSize'];
            unset($data['MaximumListSize']);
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
        if (array_key_exists('geocode', get_object_vars($data)) && null !== ($data->geocode ?? null)) {
            $normalized = $this->normalizer->normalize($data->geocode, 'json', $context);
            $dataArray['Geocode'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        $normalized_1 = $data->addressKeyFormat === null ? null : $this->normalizer->normalize($data->addressKeyFormat, 'json', $context);
        $dataArray['AddressKeyFormat'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('maximumListSize', get_object_vars($data)) && null !== ($data->maximumListSize ?? null)) {
            $dataArray['MaximumListSize'] = $data->maximumListSize;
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
        return [\ShipStream\Ups\Api\Model\LocatorRequestOriginAddress::class => false];
    }
}