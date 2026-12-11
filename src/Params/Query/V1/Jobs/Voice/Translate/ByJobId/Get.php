<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V1\Jobs\Voice\Translate\ByJobId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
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
                        'signed_url',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $include;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $include
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $include = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include = $include;
        }
        $this->validateLevel('request');
    }
}
