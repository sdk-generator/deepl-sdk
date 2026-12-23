<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum StyleAndToneVerbalVsNominalStyle: string
{
    case UseNominalStyle = 'use_nominal_style';
    case UseVerbalStyle = 'use_verbal_style';
}
