<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\StyleRules;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'detailed' => 'detailed',
            'page' => 'page',
            'page_size' => 'page_size',
        ],
    ];

    protected const array VALIDATION = [
        'page_size' => [
            'minimum' => 1,
            'maximum' => 25,
        ],
    ];

    public ?bool $detailed;
    public ?int $page;
    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $detailed = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($detailed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->detailed = $detailed;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        $this->validateLevel('request');
    }
}
