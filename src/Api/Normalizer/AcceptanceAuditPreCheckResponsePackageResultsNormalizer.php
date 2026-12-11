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
class AcceptanceAuditPreCheckResponsePackageResultsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponsePackageResults::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponsePackageResults::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponsePackageResults();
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
        if (\array_key_exists('AccessibleIndicator', $data)) {
            $object->accessibleIndicator = $data['AccessibleIndicator'];
            unset($data['AccessibleIndicator']);
        }
        if (\array_key_exists('EuropeBUIndicator', $data)) {
            $object->europeBUIndicator = $data['EuropeBUIndicator'];
            unset($data['EuropeBUIndicator']);
        }
        if (\array_key_exists('ChemicalRecordResults', $data)) {
            $values = [];
            foreach ($data['ChemicalRecordResults'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PackageResultsChemicalRecordResults::class, 'json', $context);
            }
            $object->chemicalRecordResults = $values;
            unset($data['ChemicalRecordResults']);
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
        $dataArray['PackageIdentifier'] = $data->packageIdentifier;
        if (array_key_exists('accessibleIndicator', get_object_vars($data)) && null !== ($data->accessibleIndicator ?? null)) {
            $dataArray['AccessibleIndicator'] = $data->accessibleIndicator;
        }
        if (array_key_exists('europeBUIndicator', get_object_vars($data)) && null !== ($data->europeBUIndicator ?? null)) {
            $dataArray['EuropeBUIndicator'] = $data->europeBUIndicator;
        }
        if (array_key_exists('chemicalRecordResults', get_object_vars($data)) && null !== ($data->chemicalRecordResults ?? null)) {
            $values = [];
            foreach ($data->chemicalRecordResults as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['ChemicalRecordResults'] = $values;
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
        return [\ShipStream\Ups\Api\Model\AcceptanceAuditPreCheckResponsePackageResults::class => false];
    }
}