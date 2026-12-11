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
class PackageResultsShippingLabelNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PackageResultsShippingLabel::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PackageResultsShippingLabel::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PackageResultsShippingLabel();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ImageFormat', $data)) {
            $object->imageFormat = $this->denormalizer->denormalize($data['ImageFormat'], \ShipStream\Ups\Api\Model\ShippingLabelImageFormat::class, 'json', $context);
            unset($data['ImageFormat']);
        }
        if (\array_key_exists('GraphicImage', $data)) {
            $object->graphicImage = $data['GraphicImage'];
            unset($data['GraphicImage']);
        }
        if (\array_key_exists('GraphicImagePart', $data)) {
            $values = [];
            foreach ($data['GraphicImagePart'] as $value) {
                $values[] = $value;
            }
            $object->graphicImagePart = $values;
            unset($data['GraphicImagePart']);
        }
        if (\array_key_exists('InternationalSignatureGraphicImage', $data)) {
            $object->internationalSignatureGraphicImage = $data['InternationalSignatureGraphicImage'];
            unset($data['InternationalSignatureGraphicImage']);
        }
        if (\array_key_exists('HTMLImage', $data)) {
            $object->hTMLImage = $data['HTMLImage'];
            unset($data['HTMLImage']);
        }
        if (\array_key_exists('PDF417', $data)) {
            $object->pDF417 = $data['PDF417'];
            unset($data['PDF417']);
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
        $normalized = $data->imageFormat === null ? null : $this->normalizer->normalize($data->imageFormat, 'json', $context);
        $dataArray['ImageFormat'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['GraphicImage'] = $data->graphicImage;
        if (array_key_exists('graphicImagePart', get_object_vars($data)) && null !== ($data->graphicImagePart ?? null)) {
            $values = [];
            foreach ($data->graphicImagePart as $value) {
                $values[] = $value;
            }
            $dataArray['GraphicImagePart'] = $values;
        }
        if (array_key_exists('internationalSignatureGraphicImage', get_object_vars($data)) && null !== ($data->internationalSignatureGraphicImage ?? null)) {
            $dataArray['InternationalSignatureGraphicImage'] = $data->internationalSignatureGraphicImage;
        }
        if (array_key_exists('hTMLImage', get_object_vars($data)) && null !== ($data->hTMLImage ?? null)) {
            $dataArray['HTMLImage'] = $data->hTMLImage;
        }
        if (array_key_exists('pDF417', get_object_vars($data)) && null !== ($data->pDF417 ?? null)) {
            $dataArray['PDF417'] = $data->pDF417;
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
        return [\ShipStream\Ups\Api\Model\PackageResultsShippingLabel::class => false];
    }
}