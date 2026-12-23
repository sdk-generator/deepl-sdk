<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{
    EmailAddressFormat, PhoneNumberCountryCodeFormat, PhoneNumberFormat, SpaceBetweenArabicNumeralsAndUnit,
    SpaceBetweenChineseAndEnglish, SpaceBetweenChineseCharactersAndArabicNumerals
};
use \SDKRuntime\Models\DTO;

final class Formatting extends DTO
{
    public EmailAddressFormat $email_address_format;

    public PhoneNumberCountryCodeFormat $phone_number_country_code_format;

    public PhoneNumberFormat $phone_number_format;

    public SpaceBetweenArabicNumeralsAndUnit $space_between_arabic_numerals_and_unit;

    public SpaceBetweenChineseAndEnglish $space_between_chinese_and_english;

    public SpaceBetweenChineseCharactersAndArabicNumerals $space_between_chinese_characters_and_arabic_numerals;
}
