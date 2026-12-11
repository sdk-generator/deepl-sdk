<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Setting Off Non Quoted Phrases
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Setting_off_non_quoted_phrases
 */
enum SettingOffNonQuotedPhrasesEnum: string
{
    case UseFullWidthQuotationMarks = 'use_full_width_quotation_marks';
    case UseHalfWidthQuotationMarks = 'use_half_width_quotation_marks';
}
