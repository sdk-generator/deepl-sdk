<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\Voice\Realtime;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'token',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
        $this->validateLevel('request');
    }
}
