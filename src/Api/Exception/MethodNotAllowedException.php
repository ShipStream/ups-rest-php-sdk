<?php

namespace ShipStream\Ups\Api\Exception;

abstract class MethodNotAllowedException extends \RuntimeException implements ClientException, WithResponseInterface
{
    public function __construct(string $message)
    {
        parent::__construct($message, 405);
    }
}