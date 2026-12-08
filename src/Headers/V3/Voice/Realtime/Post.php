<?php

declare(strict_types=1);

namespace DeepLSDK\Headers\V3\Voice\Realtime;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'X-DeepL-Reporting-Tag' => 'XDeepLReportingTag',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'X-DeepL-Reporting-Tag' => 'XDeepLReportingTag',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'XDeepLReportingTag' => 'X-DeepL-Reporting-Tag',
    ];

    protected const array VALIDATION = [
        'XDeepLReportingTag' => [
            'maxLength' => 100,
        ],
    ];

    public ?string $XDeepLReportingTag {
        set {
            $this->assigning('XDeepLReportingTag', $value);
            $this->XDeepLReportingTag = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $XDeepLReportingTag = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($XDeepLReportingTag !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XDeepLReportingTag = $XDeepLReportingTag;
        }
        $this->validateLevel('request');
    }
}
