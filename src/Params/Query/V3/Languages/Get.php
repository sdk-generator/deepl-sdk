<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\Languages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'resource',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'include' => 'include_',
            'resource' => 'resource',
        ],
    ];

    protected const array SERIALIZATION = [
        'include' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'include' => 'include_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'include_' => 'include',
    ];

    protected const array VALIDATION = [
        'include_' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'beta',
                        'external',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $include_;
    public \DeepLSDK\Enums\V3\Languages\Get\Query\QueryResourceEnum $resource;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $include_
     */
    public function __construct(\DeepLSDK\Enums\V3\Languages\Get\Query\QueryResourceEnum $resource, array|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
        }
        $this->resource = $resource;
        $this->validateLevel('request');
    }
}
