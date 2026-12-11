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
class ChemicalReferenceDataResponseChemicalDataNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseChemicalData::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseChemicalData::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseChemicalData();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ChemicalDetail', $data)) {
            $object->chemicalDetail = $this->denormalizer->denormalize($data['ChemicalDetail'], \ShipStream\Ups\Api\Model\ChemicalDataChemicalDetail::class, 'json', $context);
            unset($data['ChemicalDetail']);
        }
        if (\array_key_exists('ProperShippingNameDetail', $data)) {
            $object->properShippingNameDetail = $this->denormalizer->denormalize($data['ProperShippingNameDetail'], \ShipStream\Ups\Api\Model\ChemicalDataProperShippingNameDetail::class, 'json', $context);
            unset($data['ProperShippingNameDetail']);
        }
        if (\array_key_exists('PackageQuantityLimitDetail', $data)) {
            $values = [];
            foreach ($data['PackageQuantityLimitDetail'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ChemicalDataPackageQuantityLimitDetail::class, 'json', $context);
            }
            $object->packageQuantityLimitDetail = $values;
            unset($data['PackageQuantityLimitDetail']);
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
        if (array_key_exists('chemicalDetail', get_object_vars($data)) && null !== ($data->chemicalDetail ?? null)) {
            $normalized = $this->normalizer->normalize($data->chemicalDetail, 'json', $context);
            $dataArray['ChemicalDetail'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('properShippingNameDetail', get_object_vars($data)) && null !== ($data->properShippingNameDetail ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->properShippingNameDetail, 'json', $context);
            $dataArray['ProperShippingNameDetail'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('packageQuantityLimitDetail', get_object_vars($data)) && null !== ($data->packageQuantityLimitDetail ?? null)) {
            $values = [];
            foreach ($data->packageQuantityLimitDetail as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['PackageQuantityLimitDetail'] = $values;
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
        return [\ShipStream\Ups\Api\Model\ChemicalReferenceDataResponseChemicalData::class => false];
    }
}