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
class LabelResultsMailInnovationsLabelImageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LabelResultsMailInnovationsLabelImage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LabelResultsMailInnovationsLabelImage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LabelResultsMailInnovationsLabelImage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('LabelImageFormat', $data)) {
            $object->labelImageFormat = $this->denormalizer->denormalize($data['LabelImageFormat'], \ShipStream\Ups\Api\Model\MailInnovationsLabelImageLabelImageFormat::class, 'json', $context);
            unset($data['LabelImageFormat']);
        }
        if (\array_key_exists('GraphicImage', $data)) {
            $object->graphicImage = $data['GraphicImage'];
            unset($data['GraphicImage']);
        }
        if (\array_key_exists('HTMLImage', $data)) {
            $object->hTMLImage = $data['HTMLImage'];
            unset($data['HTMLImage']);
        }
        if (\array_key_exists('PDF417', $data)) {
            $object->pDF417 = $data['PDF417'];
            unset($data['PDF417']);
        }
        if (\array_key_exists('InternationalSignatureGraphicImage', $data)) {
            $object->internationalSignatureGraphicImage = $data['InternationalSignatureGraphicImage'];
            unset($data['InternationalSignatureGraphicImage']);
        }
        if (\array_key_exists('URL', $data)) {
            $object->uRL = $data['URL'];
            unset($data['URL']);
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
        $normalized = $data->labelImageFormat === null ? null : $this->normalizer->normalize($data->labelImageFormat, 'json', $context);
        $dataArray['LabelImageFormat'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['GraphicImage'] = $data->graphicImage;
        if (array_key_exists('hTMLImage', get_object_vars($data)) && null !== ($data->hTMLImage ?? null)) {
            $dataArray['HTMLImage'] = $data->hTMLImage;
        }
        if (array_key_exists('pDF417', get_object_vars($data)) && null !== ($data->pDF417 ?? null)) {
            $dataArray['PDF417'] = $data->pDF417;
        }
        if (array_key_exists('internationalSignatureGraphicImage', get_object_vars($data)) && null !== ($data->internationalSignatureGraphicImage ?? null)) {
            $dataArray['InternationalSignatureGraphicImage'] = $data->internationalSignatureGraphicImage;
        }
        if (array_key_exists('uRL', get_object_vars($data)) && null !== ($data->uRL ?? null)) {
            $dataArray['URL'] = $data->uRL;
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
        return [\ShipStream\Ups\Api\Model\LabelResultsMailInnovationsLabelImage::class => false];
    }
}