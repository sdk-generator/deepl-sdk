<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Phone Number Country Code Format
 *
 * Used by:
 * - ConfiguredRules.Formatting.Phone_number_country_code_format
 */
enum PhoneNumberCountryCodeFormatEnum: string
{
    case Use00BeforeCountryCode = 'use_00_before_country_code';
    case UsePlusSignBeforeCountryCode = 'use_plus_sign_before_country_code';
}
