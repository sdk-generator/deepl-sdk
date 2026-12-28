<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum PunctuationPeriodsInDirectQuotes: string
{
    case DoNotUse = 'do_not_use';
    case UseModel = 'use';
}
