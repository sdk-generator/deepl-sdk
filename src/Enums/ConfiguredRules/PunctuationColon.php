<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum PunctuationColon: string
{
    case UseFullWidthColon = 'use_full_width_colon';
    case UseHalfWidthColon = 'use_half_width_colon';
}
