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
class PackageHazMatPackageInformationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PackageHazMatPackageInformation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PackageHazMatPackageInformation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PackageHazMatPackageInformation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('AllPackedInOneIndicator', $data)) {
            $object->allPackedInOneIndicator = $data['AllPackedInOneIndicator'];
            unset($data['AllPackedInOneIndicator']);
        }
        if (\array_key_exists('OverPackedIndicator', $data)) {
            $object->overPackedIndicator = $data['OverPackedIndicator'];
            unset($data['OverPackedIndicator']);
        }
        if (\array_key_exists('QValue', $data)) {
            $object->qValue = $data['QValue'];
            unset($data['QValue']);
        }
        if (\array_key_exists('OuterPackagingType', $data)) {
            $object->outerPackagingType = $data['OuterPackagingType'];
            unset($data['OuterPackagingType']);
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
        if (array_key_exists('allPackedInOneIndicator', get_object_vars($data)) && null !== ($data->allPackedInOneIndicator ?? null)) {
            $dataArray['AllPackedInOneIndicator'] = $data->allPackedInOneIndicator;
        }
        if (array_key_exists('overPackedIndicator', get_object_vars($data)) && null !== ($data->overPackedIndicator ?? null)) {
            $dataArray['OverPackedIndicator'] = $data->overPackedIndicator;
        }
        if (array_key_exists('qValue', get_object_vars($data)) && null !== ($data->qValue ?? null)) {
            $dataArray['QValue'] = $data->qValue;
        }
        if (array_key_exists('outerPackagingType', get_object_vars($data)) && null !== ($data->outerPackagingType ?? null)) {
            $dataArray['OuterPackagingType'] = $data->outerPackagingType;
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
        return [\ShipStream\Ups\Api\Model\PackageHazMatPackageInformation::class => false];
    }
}