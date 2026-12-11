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
class LabelRecoveryResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LabelRecoveryResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LabelRecoveryResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LabelRecoveryResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Response', $data)) {
            $object->response = $this->denormalizer->denormalize($data['Response'], \ShipStream\Ups\Api\Model\LabelRecoveryResponseResponse::class, 'json', $context);
            unset($data['Response']);
        }
        if (\array_key_exists('ShipmentIdentificationNumber', $data)) {
            $object->shipmentIdentificationNumber = $data['ShipmentIdentificationNumber'];
            unset($data['ShipmentIdentificationNumber']);
        }
        if (\array_key_exists('LabelResults', $data)) {
            $values = [];
            foreach ($data['LabelResults'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\LabelRecoveryResponseLabelResults::class, 'json', $context);
            }
            $object->labelResults = $values;
            unset($data['LabelResults']);
        }
        if (\array_key_exists('CODTurnInPage', $data)) {
            $object->cODTurnInPage = $this->denormalizer->denormalize($data['CODTurnInPage'], \ShipStream\Ups\Api\Model\LabelRecoveryResponseCODTurnInPage::class, 'json', $context);
            unset($data['CODTurnInPage']);
        }
        if (\array_key_exists('Form', $data)) {
            $object->form = $this->denormalizer->denormalize($data['Form'], \ShipStream\Ups\Api\Model\LabelRecoveryResponseForm::class, 'json', $context);
            unset($data['Form']);
        }
        if (\array_key_exists('HighValueReport', $data)) {
            $object->highValueReport = $this->denormalizer->denormalize($data['HighValueReport'], \ShipStream\Ups\Api\Model\LabelRecoveryResponseHighValueReport::class, 'json', $context);
            unset($data['HighValueReport']);
        }
        if (\array_key_exists('TrackingCandidate', $data)) {
            $values_1 = [];
            foreach ($data['TrackingCandidate'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\LabelRecoveryResponseTrackingCandidate::class, 'json', $context);
            }
            $object->trackingCandidate = $values_1;
            unset($data['TrackingCandidate']);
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
        $normalized = $data->response === null ? null : $this->normalizer->normalize($data->response, 'json', $context);
        $dataArray['Response'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('shipmentIdentificationNumber', get_object_vars($data)) && null !== ($data->shipmentIdentificationNumber ?? null)) {
            $dataArray['ShipmentIdentificationNumber'] = $data->shipmentIdentificationNumber;
        }
        $values = null;
        if (null !== $data->labelResults) {
            $values = [];
            foreach ($data->labelResults as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['LabelResults'] = $values;
        if (array_key_exists('cODTurnInPage', get_object_vars($data)) && null !== ($data->cODTurnInPage ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->cODTurnInPage, 'json', $context);
            $dataArray['CODTurnInPage'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('form', get_object_vars($data)) && null !== ($data->form ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->form, 'json', $context);
            $dataArray['Form'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('highValueReport', get_object_vars($data)) && null !== ($data->highValueReport ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->highValueReport, 'json', $context);
            $dataArray['HighValueReport'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('trackingCandidate', get_object_vars($data)) && null !== ($data->trackingCandidate ?? null)) {
            $values_1 = [];
            foreach ($data->trackingCandidate as $value_1) {
                $normalized_5 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['TrackingCandidate'] = $values_1;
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
        return [\ShipStream\Ups\Api\Model\LabelRecoveryResponse::class => false];
    }
}