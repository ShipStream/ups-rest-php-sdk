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
class QuantumViewEventsSubscriptionEventsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\QuantumViewEventsSubscriptionEvents::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\QuantumViewEventsSubscriptionEvents::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\QuantumViewEventsSubscriptionEvents();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
            unset($data['Name']);
        }
        if (\array_key_exists('Number', $data)) {
            $object->number = $data['Number'];
            unset($data['Number']);
        }
        if (\array_key_exists('SubscriptionStatus', $data)) {
            $object->subscriptionStatus = $this->denormalizer->denormalize($data['SubscriptionStatus'], \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionStatus::class, 'json', $context);
            unset($data['SubscriptionStatus']);
        }
        if (\array_key_exists('DateRange', $data)) {
            $object->dateRange = $this->denormalizer->denormalize($data['DateRange'], \ShipStream\Ups\Api\Model\SubscriptionEventsDateRange::class, 'json', $context);
            unset($data['DateRange']);
        }
        if (\array_key_exists('SubscriptionFile', $data)) {
            $values = [];
            foreach ($data['SubscriptionFile'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile::class, 'json', $context);
            }
            $object->subscriptionFile = $values;
            unset($data['SubscriptionFile']);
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
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['Name'] = $data->name;
        }
        if (array_key_exists('number', get_object_vars($data)) && null !== ($data->number ?? null)) {
            $dataArray['Number'] = $data->number;
        }
        $normalized = $data->subscriptionStatus === null ? null : $this->normalizer->normalize($data->subscriptionStatus, 'json', $context);
        $dataArray['SubscriptionStatus'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('dateRange', get_object_vars($data)) && null !== ($data->dateRange ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->dateRange, 'json', $context);
            $dataArray['DateRange'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('subscriptionFile', get_object_vars($data)) && null !== ($data->subscriptionFile ?? null)) {
            $values = [];
            foreach ($data->subscriptionFile as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['SubscriptionFile'] = $values;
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
        return [\ShipStream\Ups\Api\Model\QuantumViewEventsSubscriptionEvents::class => false];
    }
}