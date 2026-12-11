<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Titles Of Books And Newspapers
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Titles_of_books_and_newspapers
 */
enum TitlesOfBooksAndNewspapersEnum: string
{
    case UseDoubleAngleBrackets = 'use_double_angle_brackets';
    case UseDoubleCornerBrackets = 'use_double_corner_brackets';
    case UseDoubleStraightQuotationMarks = 'use_double_straight_quotation_marks';
}
