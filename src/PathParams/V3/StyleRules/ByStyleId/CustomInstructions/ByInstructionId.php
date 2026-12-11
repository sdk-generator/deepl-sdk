<?php

declare(strict_types=1);

namespace DeepLSDK\PathParams\V3\StyleRules\ByStyleId\CustomInstructions;

final class ByInstructionId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'instruction_id',
        'style_id',
    ];

    public string $instruction_id;
    public string $style_id;

    public function __construct(string $instruction_id, string $style_id)
    {
        $this->instruction_id = $instruction_id;
        $this->style_id = $style_id;
        $this->validateLevel('request');
    }
}
