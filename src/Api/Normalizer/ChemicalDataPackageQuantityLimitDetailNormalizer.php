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
class ChemicalDataPackageQuantityLimitDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ChemicalDataPackageQuantityLimitDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ChemicalDataPackageQuantityLimitDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ChemicalDataPackageQuantityLimitDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PackageQuantityLimitTypeCode', $data)) {
            $object->packageQuantityLimitTypeCode = $data['PackageQuantityLimitTypeCode'];
            unset($data['PackageQuantityLimitTypeCode']);
        }
        if (\array_key_exists('Quantity', $data)) {
            $object->quantity = $data['Quantity'];
            unset($data['Quantity']);
        }
        if (\array_key_exists('UOM', $data)) {
            $object->uOM = $data['UOM'];
            unset($data['UOM']);
        }
        if (\array_key_exists('PackagingInstructionCode', $data)) {
            $object->packagingInstructionCode = $data['PackagingInstructionCode'];
            unset($data['PackagingInstructionCode']);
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
        if (array_key_exists('packageQuantityLimitTypeCode', get_object_vars($data)) && null !== ($data->packageQuantityLimitTypeCode ?? null)) {
            $dataArray['PackageQuantityLimitTypeCode'] = $data->packageQuantityLimitTypeCode;
        }
        if (array_key_exists('quantity', get_object_vars($data)) && null !== ($data->quantity ?? null)) {
            $dataArray['Quantity'] = $data->quantity;
        }
        if (array_key_exists('uOM', get_object_vars($data)) && null !== ($data->uOM ?? null)) {
            $dataArray['UOM'] = $data->uOM;
        }
        if (array_key_exists('packagingInstructionCode', get_object_vars($data)) && null !== ($data->packagingInstructionCode ?? null)) {
            $dataArray['PackagingInstructionCode'] = $data->packagingInstructionCode;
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
        return [\ShipStream\Ups\Api\Model\ChemicalDataPackageQuantityLimitDetail::class => false];
    }
}