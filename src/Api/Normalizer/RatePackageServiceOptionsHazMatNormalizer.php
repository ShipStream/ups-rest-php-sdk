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
class RatePackageServiceOptionsHazMatNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RatePackageServiceOptionsHazMat::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RatePackageServiceOptionsHazMat::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RatePackageServiceOptionsHazMat();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PackageIdentifier', $data)) {
            $object->packageIdentifier = $data['PackageIdentifier'];
            unset($data['PackageIdentifier']);
        }
        if (\array_key_exists('QValue', $data)) {
            $object->qValue = $data['QValue'];
            unset($data['QValue']);
        }
        if (\array_key_exists('OverPackedIndicator', $data)) {
            $object->overPackedIndicator = $data['OverPackedIndicator'];
            unset($data['OverPackedIndicator']);
        }
        if (\array_key_exists('AllPackedInOneIndicator', $data)) {
            $object->allPackedInOneIndicator = $data['AllPackedInOneIndicator'];
            unset($data['AllPackedInOneIndicator']);
        }
        if (\array_key_exists('HazMatChemicalRecord', $data)) {
            $values = [];
            foreach ($data['HazMatChemicalRecord'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\HazMatHazMatChemicalRecord::class, 'json', $context);
            }
            $object->hazMatChemicalRecord = $values;
            unset($data['HazMatChemicalRecord']);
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
        if (array_key_exists('packageIdentifier', get_object_vars($data)) && null !== ($data->packageIdentifier ?? null)) {
            $dataArray['PackageIdentifier'] = $data->packageIdentifier;
        }
        if (array_key_exists('qValue', get_object_vars($data)) && null !== ($data->qValue ?? null)) {
            $dataArray['QValue'] = $data->qValue;
        }
        if (array_key_exists('overPackedIndicator', get_object_vars($data)) && null !== ($data->overPackedIndicator ?? null)) {
            $dataArray['OverPackedIndicator'] = $data->overPackedIndicator;
        }
        if (array_key_exists('allPackedInOneIndicator', get_object_vars($data)) && null !== ($data->allPackedInOneIndicator ?? null)) {
            $dataArray['AllPackedInOneIndicator'] = $data->allPackedInOneIndicator;
        }
        $values = null;
        if (null !== $data->hazMatChemicalRecord) {
            $values = [];
            foreach ($data->hazMatChemicalRecord as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['HazMatChemicalRecord'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\RatePackageServiceOptionsHazMat::class => false];
    }
}