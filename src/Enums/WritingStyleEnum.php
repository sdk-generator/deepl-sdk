<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Specify a style to rephrase your text in a way that fits your audience and goals.
 * The `prefer_` prefix allows falling back to the default style if the language does not yet support styles.
 *
 * Used by:
 * - WritingStyle
 */
enum WritingStyleEnum: string
{
    case Academic = 'academic';
    case Business = 'business';
    case Casual = 'casual';
    case Default_ = 'default';
    case PreferAcademic = 'prefer_academic';
    case PreferBusiness = 'prefer_business';
    case PreferCasual = 'prefer_casual';
    case PreferSimple = 'prefer_simple';
    case Simple = 'simple';
}
