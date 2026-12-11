<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V2\Languages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\DeepLSDK\Enums\Type\V2LanguagesEnum $type;

    public function __construct(\DeepLSDK\Enums\Type\V2LanguagesEnum|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
