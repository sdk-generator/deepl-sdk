<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Sets which version of the tag handling algorithm should be used. Options currently available:
 * * `v1`: Traditional algorithm (will become deprecated in the future).
 * * `v2`: Improved algorithm released in October 2025. This is the default.
 *
 * The `tag_handling_version` field in the response shows which version was applied.
 *
 * Used by:
 * - TagHandlingVersionOption
 * - V2.Translate.Post.TranslationsItem.Tag_handling_version
 */
enum HandlingVersionOptionEnum: string
{
    case V1 = 'v1';
    case V2 = 'v2';
}
