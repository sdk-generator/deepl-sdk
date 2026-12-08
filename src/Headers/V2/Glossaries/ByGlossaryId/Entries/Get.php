<?php

declare(strict_types=1);

namespace DeepLSDK\Headers\V2\Glossaries\ByGlossaryId\Entries;

final class Get extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'Accept' => 'Accept',
        ],
    ];

    public ?string $Accept;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Accept = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Accept !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Accept = $Accept;
        }
        $this->validateLevel('request');
    }
}
