<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V2\Admin\Analytics\CustomTags;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'end_date',
        'start_date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'aggregate_by' => 'aggregate_by',
            'end_date' => 'end_date',
            'page' => 'page',
            'start_date' => 'start_date',
        ],
    ];

    public ?\DeepLSDK\Enums\V2\Admin\Analytics\CustomTags\Get\Query\AggregateByEnum $aggregate_by;
    public string $end_date;
    public ?int $page;
    public string $start_date;

    public function __construct(string $end_date, string $start_date, \DeepLSDK\Enums\V2\Admin\Analytics\CustomTags\Get\Query\AggregateByEnum|null|\SDKGenerator\Runtime\Omitted $aggregate_by = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregate_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregate_by = $aggregate_by;
        }
        $this->end_date = $end_date;
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
