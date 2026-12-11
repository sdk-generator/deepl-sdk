<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\Languages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'resource',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'include' => 'multi',
    ];

    protected const array VALIDATION = [
        'include' => [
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
    public ?array $include;
    public \DeepLSDK\Enums\ResourceEnum $resource;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $include
     */
    public function __construct(\DeepLSDK\Enums\ResourceEnum $resource, array|null|\SDKGenerator\Runtime\Omitted $include = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include = $include;
        }
        $this->resource = $resource;
        $this->validateLevel('request');
    }
}
