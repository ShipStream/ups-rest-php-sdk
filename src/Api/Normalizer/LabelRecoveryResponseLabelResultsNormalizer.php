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
class LabelRecoveryResponseLabelResultsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LabelRecoveryResponseLabelResults::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LabelRecoveryResponseLabelResults::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LabelRecoveryResponseLabelResults();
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
        if (\array_key_exists('LabelImage', $data)) {
            $object->labelImage = $this->denormalizer->denormalize($data['LabelImage'], \ShipStream\Ups\Api\Model\LabelResultsLabelImage::class, 'json', $context);
            unset($data['LabelImage']);
        }
        if (\array_key_exists('MailInnovationsTrackingNumber', $data)) {
            $object->mailInnovationsTrackingNumber = $data['MailInnovationsTrackingNumber'];
            unset($data['MailInnovationsTrackingNumber']);
        }
        if (\array_key_exists('MailInnovationsLabelImage', $data)) {
            $object->mailInnovationsLabelImage = $this->denormalizer->denormalize($data['MailInnovationsLabelImage'], \ShipStream\Ups\Api\Model\LabelResultsMailInnovationsLabelImage::class, 'json', $context);
            unset($data['MailInnovationsLabelImage']);
        }
        if (\array_key_exists('Receipt', $data)) {
            $object->receipt = $this->denormalizer->denormalize($data['Receipt'], \ShipStream\Ups\Api\Model\LabelResultsReceipt::class, 'json', $context);
            unset($data['Receipt']);
        }
        if (\array_key_exists('Form', $data)) {
            $object->form = $this->denormalizer->denormalize($data['Form'], \ShipStream\Ups\Api\Model\LabelResultsForm::class, 'json', $context);
            unset($data['Form']);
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
        if (array_key_exists('trackingNumber', get_object_vars($data)) && null !== ($data->trackingNumber ?? null)) {
            $dataArray['TrackingNumber'] = $data->trackingNumber;
        }
        if (array_key_exists('labelImage', get_object_vars($data)) && null !== ($data->labelImage ?? null)) {
            $normalized = $this->normalizer->normalize($data->labelImage, 'json', $context);
            $dataArray['LabelImage'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('mailInnovationsTrackingNumber', get_object_vars($data)) && null !== ($data->mailInnovationsTrackingNumber ?? null)) {
            $dataArray['MailInnovationsTrackingNumber'] = $data->mailInnovationsTrackingNumber;
        }
        if (array_key_exists('mailInnovationsLabelImage', get_object_vars($data)) && null !== ($data->mailInnovationsLabelImage ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->mailInnovationsLabelImage, 'json', $context);
            $dataArray['MailInnovationsLabelImage'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('receipt', get_object_vars($data)) && null !== ($data->receipt ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->receipt, 'json', $context);
            $dataArray['Receipt'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('form', get_object_vars($data)) && null !== ($data->form ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->form, 'json', $context);
            $dataArray['Form'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\LabelRecoveryResponseLabelResults::class => false];
    }
}