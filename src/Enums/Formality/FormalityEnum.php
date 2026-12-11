<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Formality;

/**
 * Sets whether the translated text should lean towards formal or informal language.
 * This feature is only available for certain target languages. Setting this parameter
 * with a target language that does not support formality will fail, unless one of the
 * `prefer_...` options are used.
 * Possible options are:
 *   * `default` (default)
 *   * `more` - for a more formal language
 *   * `less` - for a more informal language
 *   * `prefer_more` - for a more formal language if available, otherwise fallback to default formality
 *   * `prefer_less` - for a more informal language if available, otherwise fallback to default formality
 *
 * Used by:
 * - Formality
 */
enum FormalityEnum: string
{
    case Default_ = 'default';
    case Less = 'less';
    case More = 'more';
    case PreferLess = 'prefer_less';
    case PreferMore = 'prefer_more';
}
