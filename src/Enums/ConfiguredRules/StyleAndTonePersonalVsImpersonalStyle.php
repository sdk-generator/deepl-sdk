<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum StyleAndTonePersonalVsImpersonalStyle: string
{
    case UseImpersonalStyle = 'use_impersonal_style';
    case UsePersonalStyle = 'use_personal_style';
}
