<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Formality;

/**
 * Sets whether the translated text should lean towards formal or informal language.
 * Possible options are:
 *   * `default` - use the default formality for the target language
 *   * `formal`/`more` - for a more formal language
 *   * `informal`/`less` - for a more informal language
 *
 * Used by:
 * - VoiceFormality
 */
enum VoiceEnum: string
{
    case Default_ = 'default';
    case Formal = 'formal';
    case Informal = 'informal';
    case Less = 'less';
    case More = 'more';
}
