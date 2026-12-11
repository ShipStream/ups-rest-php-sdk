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
class AccessPointSearchIncludeCriteriaNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\AccessPointSearchIncludeCriteria::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\AccessPointSearchIncludeCriteria::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\AccessPointSearchIncludeCriteria();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('MerchantAccountNumberList', $data)) {
            $object->merchantAccountNumberList = $this->denormalizer->denormalize($data['MerchantAccountNumberList'], \ShipStream\Ups\Api\Model\IncludeCriteriaMerchantAccountNumberList::class, 'json', $context);
            unset($data['MerchantAccountNumberList']);
        }
        if (\array_key_exists('SearchFilter', $data)) {
            $object->searchFilter = $this->denormalizer->denormalize($data['SearchFilter'], \ShipStream\Ups\Api\Model\IncludeCriteriaSearchFilter::class, 'json', $context);
            unset($data['SearchFilter']);
        }
        if (\array_key_exists('ServiceOfferingList', $data)) {
            $object->serviceOfferingList = $this->denormalizer->denormalize($data['ServiceOfferingList'], \ShipStream\Ups\Api\Model\IncludeCriteriaServiceOfferingList::class, 'json', $context);
            unset($data['ServiceOfferingList']);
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
        if (array_key_exists('merchantAccountNumberList', get_object_vars($data)) && null !== ($data->merchantAccountNumberList ?? null)) {
            $normalized = $this->normalizer->normalize($data->merchantAccountNumberList, 'json', $context);
            $dataArray['MerchantAccountNumberList'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('searchFilter', get_object_vars($data)) && null !== ($data->searchFilter ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->searchFilter, 'json', $context);
            $dataArray['SearchFilter'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('serviceOfferingList', get_object_vars($data)) && null !== ($data->serviceOfferingList ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->serviceOfferingList, 'json', $context);
            $dataArray['ServiceOfferingList'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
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
        return [\ShipStream\Ups\Api\Model\AccessPointSearchIncludeCriteria::class => false];
    }
}