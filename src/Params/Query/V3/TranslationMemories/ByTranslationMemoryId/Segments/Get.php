<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\TranslationMemories\ByTranslationMemoryId\Segments;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'filter_case_sensitive' => 'filter_case_sensitive',
            'filter_text' => 'filter_text',
            'page_cursor' => 'page_cursor',
            'page_size' => 'page_size',
        ],
    ];

    protected const array VALIDATION = [
        'filter_text' => [
            'minLength' => 2,
        ],
        'page_size' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
    ];

    public ?bool $filter_case_sensitive;
    public ?string $filter_text {
        set {
            $this->assigning('filter_text', $value);
            $this->filter_text = $value;
        }
    }
    public ?string $page_cursor;
    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $filter_case_sensitive = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $filter_text = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_cursor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($filter_case_sensitive !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filter_case_sensitive = $filter_case_sensitive;
        }
        if ($filter_text !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filter_text = $filter_text;
        }
        if ($page_cursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_cursor = $page_cursor;
        }
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        $this->validateLevel('request');
    }
}
