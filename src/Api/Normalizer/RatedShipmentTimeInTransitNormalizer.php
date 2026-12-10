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
class RatedShipmentTimeInTransitNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RatedShipmentTimeInTransit::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RatedShipmentTimeInTransit::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RatedShipmentTimeInTransit();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PickupDate', $data)) {
            $object->pickupDate = $data['PickupDate'];
            unset($data['PickupDate']);
        }
        if (\array_key_exists('DocumentsOnlyIndicator', $data)) {
            $object->documentsOnlyIndicator = $data['DocumentsOnlyIndicator'];
            unset($data['DocumentsOnlyIndicator']);
        }
        if (\array_key_exists('PackageBillType', $data)) {
            $object->packageBillType = $data['PackageBillType'];
            unset($data['PackageBillType']);
        }
        if (\array_key_exists('ServiceSummary', $data)) {
            $object->serviceSummary = $this->denormalizer->denormalize($data['ServiceSummary'], \ShipStream\Ups\Api\Model\TimeInTransitServiceSummary::class, 'json', $context);
            unset($data['ServiceSummary']);
        }
        if (\array_key_exists('AutoDutyCode', $data)) {
            $object->autoDutyCode = $data['AutoDutyCode'];
            unset($data['AutoDutyCode']);
        }
        if (\array_key_exists('Disclaimer', $data)) {
            $object->disclaimer = $data['Disclaimer'];
            unset($data['Disclaimer']);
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
        $dataArray['PickupDate'] = $data->pickupDate;
        if (array_key_exists('documentsOnlyIndicator', get_object_vars($data)) && null !== ($data->documentsOnlyIndicator ?? null)) {
            $dataArray['DocumentsOnlyIndicator'] = $data->documentsOnlyIndicator;
        }
        if (array_key_exists('packageBillType', get_object_vars($data)) && null !== ($data->packageBillType ?? null)) {
            $dataArray['PackageBillType'] = $data->packageBillType;
        }
        $normalized = $data->serviceSummary === null ? null : $this->normalizer->normalize($data->serviceSummary, 'json', $context);
        $dataArray['ServiceSummary'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('autoDutyCode', get_object_vars($data)) && null !== ($data->autoDutyCode ?? null)) {
            $dataArray['AutoDutyCode'] = $data->autoDutyCode;
        }
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $dataArray['Disclaimer'] = $data->disclaimer;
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
        return [\ShipStream\Ups\Api\Model\RatedShipmentTimeInTransit::class => false];
    }
}