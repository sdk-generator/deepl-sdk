<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V2\Languages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'type' => 'type',
        ],
    ];

    public ?\DeepLSDK\Enums\V2\Languages\Get\Query\QueryTypeEnum $type;

    public function __construct(\DeepLSDK\Enums\V2\Languages\Get\Query\QueryTypeEnum|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
