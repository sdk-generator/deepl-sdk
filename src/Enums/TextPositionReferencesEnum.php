<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Text Position References
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Text_position_references
 */
enum TextPositionReferencesEnum: string
{
    case AvoidDirectionalTermsAsOnlyReferenceToPositionInTextSpecifyExactPositionInstead = 'avoid_directional_terms_as_only_reference_to_position_in_text_specify_exact_position_instead';
}
