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
class TrackSubsServiceRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\TrackSubsServiceRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\TrackSubsServiceRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\TrackSubsServiceRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('locale', $data)) {
            $object->locale = $data['locale'];
            unset($data['locale']);
        }
        if (\array_key_exists('countryCode', $data)) {
            $object->countryCode = $data['countryCode'];
            unset($data['countryCode']);
        }
        if (\array_key_exists('trackingNumberList', $data)) {
            $values = [];
            foreach ($data['trackingNumberList'] as $value) {
                $values[] = $value;
            }
            $object->trackingNumberList = $values;
            unset($data['trackingNumberList']);
        }
        if (\array_key_exists('scanPreference', $data)) {
            $values_1 = [];
            foreach ($data['scanPreference'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->scanPreference = $values_1;
            unset($data['scanPreference']);
        }
        if (\array_key_exists('destination', $data)) {
            $object->destination = $this->denormalizer->denormalize($data['destination'], \ShipStream\Ups\Api\Model\Destination::class, 'json', $context);
            unset($data['destination']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['locale'] = $data->locale;
        $dataArray['countryCode'] = $data->countryCode;
        $values = null;
        if (null !== $data->trackingNumberList) {
            $values = [];
            foreach ($data->trackingNumberList as $value) {
                $values[] = $value;
            }
        }
        $dataArray['trackingNumberList'] = $values;
        if (array_key_exists('scanPreference', get_object_vars($data)) && null !== ($data->scanPreference ?? null)) {
            $values_1 = [];
            foreach ($data->scanPreference as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['scanPreference'] = $values_1;
        }
        $normalized = $data->destination === null ? null : $this->normalizer->normalize($data->destination, 'json', $context);
        $dataArray['destination'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\TrackSubsServiceRequest::class => false];
    }
}