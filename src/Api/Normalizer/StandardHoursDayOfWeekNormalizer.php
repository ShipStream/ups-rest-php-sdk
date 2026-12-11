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
class StandardHoursDayOfWeekNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\StandardHoursDayOfWeek::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\StandardHoursDayOfWeek::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\StandardHoursDayOfWeek();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Day', $data)) {
            $object->day = $data['Day'];
            unset($data['Day']);
        }
        if (\array_key_exists('OpenHours', $data) && $data['OpenHours'] !== null) {
            $values = [];
            foreach ($data['OpenHours'] as $value) {
                $values[] = $value;
            }
            $object->openHours = $values;
            unset($data['OpenHours']);
        }
        elseif (\array_key_exists('OpenHours', $data)) {
            $object->openHours = null;
            unset($data['OpenHours']);
        }
        if (\array_key_exists('CloseHours', $data) && $data['CloseHours'] !== null) {
            $values_1 = [];
            foreach ($data['CloseHours'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->closeHours = $values_1;
            unset($data['CloseHours']);
        }
        elseif (\array_key_exists('CloseHours', $data)) {
            $object->closeHours = null;
            unset($data['CloseHours']);
        }
        if (\array_key_exists('LatestDropOffHours', $data)) {
            $object->latestDropOffHours = $data['LatestDropOffHours'];
            unset($data['LatestDropOffHours']);
        }
        if (\array_key_exists('PrepHours', $data)) {
            $object->prepHours = $data['PrepHours'];
            unset($data['PrepHours']);
        }
        if (\array_key_exists('ClosedIndicator', $data)) {
            $object->closedIndicator = $data['ClosedIndicator'];
            unset($data['ClosedIndicator']);
        }
        if (\array_key_exists('Open24HoursIndicator', $data)) {
            $object->open24HoursIndicator = $data['Open24HoursIndicator'];
            unset($data['Open24HoursIndicator']);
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
        $dataArray['Day'] = $data->day;
        if (array_key_exists('openHours', get_object_vars($data)) && null !== ($data->openHours ?? null)) {
            $values = [];
            foreach ($data->openHours as $value) {
                $values[] = $value;
            }
            $dataArray['OpenHours'] = $values;
        }
        if (array_key_exists('closeHours', get_object_vars($data)) && null !== ($data->closeHours ?? null)) {
            $values_1 = [];
            foreach ($data->closeHours as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['CloseHours'] = $values_1;
        }
        if (array_key_exists('latestDropOffHours', get_object_vars($data)) && null !== ($data->latestDropOffHours ?? null)) {
            $dataArray['LatestDropOffHours'] = $data->latestDropOffHours;
        }
        if (array_key_exists('prepHours', get_object_vars($data)) && null !== ($data->prepHours ?? null)) {
            $dataArray['PrepHours'] = $data->prepHours;
        }
        if (array_key_exists('closedIndicator', get_object_vars($data)) && null !== ($data->closedIndicator ?? null)) {
            $dataArray['ClosedIndicator'] = $data->closedIndicator;
        }
        if (array_key_exists('open24HoursIndicator', get_object_vars($data)) && null !== ($data->open24HoursIndicator ?? null)) {
            $dataArray['Open24HoursIndicator'] = $data->open24HoursIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\StandardHoursDayOfWeek::class => false];
    }
}