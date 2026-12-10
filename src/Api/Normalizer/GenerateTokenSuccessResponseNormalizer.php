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
class GenerateTokenSuccessResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\GenerateTokenSuccessResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\GenerateTokenSuccessResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\GenerateTokenSuccessResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('refresh_token_expires_in', $data) && $data['refresh_token_expires_in'] !== null) {
            $object->refreshTokenExpiresIn = $data['refresh_token_expires_in'];
            unset($data['refresh_token_expires_in']);
        }
        elseif (\array_key_exists('refresh_token_expires_in', $data)) {
            $object->refreshTokenExpiresIn = null;
            unset($data['refresh_token_expires_in']);
        }
        if (\array_key_exists('refresh_token_status', $data) && $data['refresh_token_status'] !== null) {
            $object->refreshTokenStatus = $data['refresh_token_status'];
            unset($data['refresh_token_status']);
        }
        elseif (\array_key_exists('refresh_token_status', $data)) {
            $object->refreshTokenStatus = null;
            unset($data['refresh_token_status']);
        }
        if (\array_key_exists('token_type', $data)) {
            $object->tokenType = $data['token_type'];
            unset($data['token_type']);
        }
        if (\array_key_exists('issued_at', $data)) {
            $object->issuedAt = $data['issued_at'];
            unset($data['issued_at']);
        }
        if (\array_key_exists('client_id', $data)) {
            $object->clientId = $data['client_id'];
            unset($data['client_id']);
        }
        if (\array_key_exists('access_token', $data)) {
            $object->accessToken = $data['access_token'];
            unset($data['access_token']);
        }
        if (\array_key_exists('refresh_token', $data) && $data['refresh_token'] !== null) {
            $object->refreshToken = $data['refresh_token'];
            unset($data['refresh_token']);
        }
        elseif (\array_key_exists('refresh_token', $data)) {
            $object->refreshToken = null;
            unset($data['refresh_token']);
        }
        if (\array_key_exists('scope', $data)) {
            $object->scope = $data['scope'];
            unset($data['scope']);
        }
        if (\array_key_exists('refresh_token_issued_at', $data) && $data['refresh_token_issued_at'] !== null) {
            $object->refreshTokenIssuedAt = $data['refresh_token_issued_at'];
            unset($data['refresh_token_issued_at']);
        }
        elseif (\array_key_exists('refresh_token_issued_at', $data)) {
            $object->refreshTokenIssuedAt = null;
            unset($data['refresh_token_issued_at']);
        }
        if (\array_key_exists('expires_in', $data)) {
            $object->expiresIn = $data['expires_in'];
            unset($data['expires_in']);
        }
        if (\array_key_exists('refresh_count', $data)) {
            $object->refreshCount = $data['refresh_count'];
            unset($data['refresh_count']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
            unset($data['status']);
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
        if (array_key_exists('refreshTokenExpiresIn', get_object_vars($data)) && null !== ($data->refreshTokenExpiresIn ?? null)) {
            $dataArray['refresh_token_expires_in'] = $data->refreshTokenExpiresIn;
        }
        if (array_key_exists('refreshTokenStatus', get_object_vars($data)) && null !== ($data->refreshTokenStatus ?? null)) {
            $dataArray['refresh_token_status'] = $data->refreshTokenStatus;
        }
        if (array_key_exists('tokenType', get_object_vars($data)) && null !== ($data->tokenType ?? null)) {
            $dataArray['token_type'] = $data->tokenType;
        }
        if (array_key_exists('issuedAt', get_object_vars($data)) && null !== ($data->issuedAt ?? null)) {
            $dataArray['issued_at'] = $data->issuedAt;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['client_id'] = $data->clientId;
        }
        if (array_key_exists('accessToken', get_object_vars($data)) && null !== ($data->accessToken ?? null)) {
            $dataArray['access_token'] = $data->accessToken;
        }
        if (array_key_exists('refreshToken', get_object_vars($data)) && null !== ($data->refreshToken ?? null)) {
            $dataArray['refresh_token'] = $data->refreshToken;
        }
        if (array_key_exists('scope', get_object_vars($data)) && null !== ($data->scope ?? null)) {
            $dataArray['scope'] = $data->scope;
        }
        if (array_key_exists('refreshTokenIssuedAt', get_object_vars($data)) && null !== ($data->refreshTokenIssuedAt ?? null)) {
            $dataArray['refresh_token_issued_at'] = $data->refreshTokenIssuedAt;
        }
        if (array_key_exists('expiresIn', get_object_vars($data)) && null !== ($data->expiresIn ?? null)) {
            $dataArray['expires_in'] = $data->expiresIn;
        }
        if (array_key_exists('refreshCount', get_object_vars($data)) && null !== ($data->refreshCount ?? null)) {
            $dataArray['refresh_count'] = $data->refreshCount;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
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
        return [\ShipStream\Ups\Api\Model\GenerateTokenSuccessResponse::class => false];
    }
}