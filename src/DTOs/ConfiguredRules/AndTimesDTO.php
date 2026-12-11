<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

final class AndTimesDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Formatting options for Calendar Era
     */
    public \DeepLSDK\Enums\CalendarEraEnum $calendar_era;
    /**
     * Formatting options for Centuries
     */
    public \DeepLSDK\Enums\CenturiesEnum $centuries;
    /**
     * Formatting options for Date Format
     */
    public \DeepLSDK\Enums\DateFormatEnum $date_format;
    /**
     * Formatting options for Dates In Numerical Form
     */
    public \DeepLSDK\Enums\DatesInNumericalFormEnum $dates_in_numerical_form;
    /**
     * Formatting options for Decades
     */
    public \DeepLSDK\Enums\DecadesEnum $decades;
    /**
     * Formatting options for Hours Minutes Seconds Separator
     */
    public \DeepLSDK\Enums\HoursMinutesSecondsSeparatorEnum $hours_minutes_seconds_separator;
    /**
     * Formatting options for Hours Minutes Separator
     */
    public \DeepLSDK\Enums\HoursMinutesSeparatorEnum $hours_minutes_separator;
    /**
     * Formatting options for Midnight In Numerals
     */
    public \DeepLSDK\Enums\MidnightInNumeralsEnum $midnight_in_numerals;
    /**
     * Formatting options for Single Digit Days And Months
     */
    public \DeepLSDK\Enums\SingleDigitDaysAndMonthsEnum $single_digit_days_and_months;
    /**
     * Formatting options for Single Digit Hours
     */
    public \DeepLSDK\Enums\SingleDigitDaysAndMonthsEnum $single_digit_hours;
    /**
     * Formatting options for Time Format
     */
    public \DeepLSDK\Enums\TimeFormatEnum $time_format;
    /**
     * Formatting options for Writing Dates
     */
    public \DeepLSDK\Enums\WritingDatesEnum $writing_dates;
    /**
     * Formatting options for Years
     */
    public \DeepLSDK\Enums\YearsEnum $years;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'calendar_era' => is_string($value) ? $this->calendar_era = \DeepLSDK\Enums\CalendarEraEnum::from($value) : parent::assignMember($name, $value),
            'centuries' => is_string($value) ? $this->centuries = \DeepLSDK\Enums\CenturiesEnum::from($value) : parent::assignMember($name, $value),
            'date_format' => is_string($value) ? $this->date_format = \DeepLSDK\Enums\DateFormatEnum::from($value) : parent::assignMember($name, $value),
            'dates_in_numerical_form' => is_string($value) ? $this->dates_in_numerical_form = \DeepLSDK\Enums\DatesInNumericalFormEnum::from($value) : parent::assignMember($name, $value),
            'decades' => is_string($value) ? $this->decades = \DeepLSDK\Enums\DecadesEnum::from($value) : parent::assignMember($name, $value),
            'hours_minutes_seconds_separator' => is_string($value) ? $this->hours_minutes_seconds_separator = \DeepLSDK\Enums\HoursMinutesSecondsSeparatorEnum::from($value) : parent::assignMember($name, $value),
            'hours_minutes_separator' => is_string($value) ? $this->hours_minutes_separator = \DeepLSDK\Enums\HoursMinutesSeparatorEnum::from($value) : parent::assignMember($name, $value),
            'midnight_in_numerals' => is_string($value) ? $this->midnight_in_numerals = \DeepLSDK\Enums\MidnightInNumeralsEnum::from($value) : parent::assignMember($name, $value),
            'single_digit_days_and_months' => is_string($value) ? $this->single_digit_days_and_months = \DeepLSDK\Enums\SingleDigitDaysAndMonthsEnum::from($value) : parent::assignMember($name, $value),
            'single_digit_hours' => is_string($value) ? $this->single_digit_hours = \DeepLSDK\Enums\SingleDigitDaysAndMonthsEnum::from($value) : parent::assignMember($name, $value),
            'time_format' => is_string($value) ? $this->time_format = \DeepLSDK\Enums\TimeFormatEnum::from($value) : parent::assignMember($name, $value),
            'writing_dates' => is_string($value) ? $this->writing_dates = \DeepLSDK\Enums\WritingDatesEnum::from($value) : parent::assignMember($name, $value),
            'years' => is_string($value) ? $this->years = \DeepLSDK\Enums\YearsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
