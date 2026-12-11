<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Sets whether the translation engine should first split the input into sentences.
 *
 * Possible values are:
 *   * 0 - no splitting at all, whole input is treated as one sentence
 *   * 1 (default when tag_handling is not set to html) - splits on punctuation and on newlines
 *   * nonewlines (default when tag_handling=html) - splits on punctuation only, ignoring newlines
 *
 * Used by:
 * - SplitSentencesOption
 */
enum SplitSentencesOptionEnum: string
{
    case Value0 = '0';
    case Value1 = '1';
    case Nonewlines = 'nonewlines';
}
