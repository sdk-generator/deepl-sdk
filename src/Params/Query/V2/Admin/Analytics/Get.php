<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V2\Admin\Analytics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'end_date',
        'start_date',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $end_date;
    public ?\DeepLSDK\Enums\GroupByEnum $group_by;
    public string $start_date;

    public function __construct(string $end_date, string $start_date, \DeepLSDK\Enums\GroupByEnum|null|\SDKGenerator\Runtime\Omitted $group_by = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->end_date = $end_date;
        if ($group_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->group_by = $group_by;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
