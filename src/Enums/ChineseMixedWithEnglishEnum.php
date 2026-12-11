<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Chinese Mixed With English
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Chinese_mixed_with_english
 */
enum ChineseMixedWithEnglishEnum: string
{
    case DoNotPlaceEnglishInQuotationMarks = 'do_not_place_english_in_quotation_marks';
    case PlaceEnglishInQuotationMarks = 'place_english_in_quotation_marks';
}
