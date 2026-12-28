<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{
    FormattingEmailAddressFormat, FormattingPhoneNumberCountryCodeFormat, FormattingPhoneNumberFormat,
    FormattingSpaceBetweenArabicNumeralsAndUnit, FormattingSpaceBetweenChineseAndEnglish,
    FormattingSpaceBetweenChineseCharactersAndArabicNumerals
};
use \SDKRuntime\Models\DTO;

final class Formatting extends DTO
{
    public FormattingEmailAddressFormat $email_address_format;

    public FormattingPhoneNumberCountryCodeFormat $phone_number_country_code_format;

    public FormattingPhoneNumberFormat $phone_number_format;

    public FormattingSpaceBetweenArabicNumeralsAndUnit $space_between_arabic_numerals_and_unit;

    public FormattingSpaceBetweenChineseAndEnglish $space_between_chinese_and_english;

    public FormattingSpaceBetweenChineseCharactersAndArabicNumerals $space_between_chinese_characters_and_arabic_numerals;
}
