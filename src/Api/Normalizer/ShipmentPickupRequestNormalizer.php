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
class ShipmentPickupRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentPickupRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentPickupRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentPickupRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('AdditionalComments', $data)) {
            $object->additionalComments = $data['AdditionalComments'];
            unset($data['AdditionalComments']);
        }
        if (\array_key_exists('Requester', $data)) {
            $object->requester = $this->denormalizer->denormalize($data['Requester'], \ShipStream\Ups\Api\Model\PickupRequestRequester::class, 'json', $context);
            unset($data['Requester']);
        }
        if (\array_key_exists('PickupDate', $data)) {
            $object->pickupDate = $data['PickupDate'];
            unset($data['PickupDate']);
        }
        if (\array_key_exists('EarliestTimeReady', $data)) {
            $object->earliestTimeReady = $data['EarliestTimeReady'];
            unset($data['EarliestTimeReady']);
        }
        if (\array_key_exists('LatestTimeReady', $data)) {
            $object->latestTimeReady = $data['LatestTimeReady'];
            unset($data['LatestTimeReady']);
        }
        if (\array_key_exists('POM', $data)) {
            $object->pOM = $this->denormalizer->denormalize($data['POM'], \ShipStream\Ups\Api\Model\PickupRequestPOM::class, 'json', $context);
            unset($data['POM']);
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
        if (array_key_exists('additionalComments', get_object_vars($data)) && null !== ($data->additionalComments ?? null)) {
            $dataArray['AdditionalComments'] = $data->additionalComments;
        }
        if (array_key_exists('requester', get_object_vars($data)) && null !== ($data->requester ?? null)) {
            $normalized = $this->normalizer->normalize($data->requester, 'json', $context);
            $dataArray['Requester'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        $dataArray['PickupDate'] = $data->pickupDate;
        if (array_key_exists('earliestTimeReady', get_object_vars($data)) && null !== ($data->earliestTimeReady ?? null)) {
            $dataArray['EarliestTimeReady'] = $data->earliestTimeReady;
        }
        $dataArray['LatestTimeReady'] = $data->latestTimeReady;
        if (array_key_exists('pOM', get_object_vars($data)) && null !== ($data->pOM ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->pOM, 'json', $context);
            $dataArray['POM'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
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
        return [\ShipStream\Ups\Api\Model\ShipmentPickupRequest::class => false];
    }
}