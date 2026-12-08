<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V1\Jobs\Voice\Translate\ByJobId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'include' => 'include_',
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
                        'signed_url',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $include_;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $include_
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
        }
        $this->validateLevel('request');
    }
}
