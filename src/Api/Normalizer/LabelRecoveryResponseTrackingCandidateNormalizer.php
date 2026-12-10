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
class LabelRecoveryResponseTrackingCandidateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LabelRecoveryResponseTrackingCandidate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LabelRecoveryResponseTrackingCandidate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LabelRecoveryResponseTrackingCandidate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('DestinationPostalCode', $data)) {
            $object->destinationPostalCode = $data['DestinationPostalCode'];
            unset($data['DestinationPostalCode']);
        }
        if (\array_key_exists('DestinationCountryCode', $data)) {
            $object->destinationCountryCode = $data['DestinationCountryCode'];
            unset($data['DestinationCountryCode']);
        }
        if (\array_key_exists('PickupDateRange', $data)) {
            $object->pickupDateRange = $this->denormalizer->denormalize($data['PickupDateRange'], \ShipStream\Ups\Api\Model\TrackingCandidatePickupDateRange::class, 'json', $context);
            unset($data['PickupDateRange']);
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
        $dataArray['TrackingNumber'] = $data->trackingNumber;
        if (array_key_exists('destinationPostalCode', get_object_vars($data)) && null !== ($data->destinationPostalCode ?? null)) {
            $dataArray['DestinationPostalCode'] = $data->destinationPostalCode;
        }
        if (array_key_exists('destinationCountryCode', get_object_vars($data)) && null !== ($data->destinationCountryCode ?? null)) {
            $dataArray['DestinationCountryCode'] = $data->destinationCountryCode;
        }
        if (array_key_exists('pickupDateRange', get_object_vars($data)) && null !== ($data->pickupDateRange ?? null)) {
            $normalized = $this->normalizer->normalize($data->pickupDateRange, 'json', $context);
            $dataArray['PickupDateRange'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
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
        return [\ShipStream\Ups\Api\Model\LabelRecoveryResponseTrackingCandidate::class => false];
    }
}