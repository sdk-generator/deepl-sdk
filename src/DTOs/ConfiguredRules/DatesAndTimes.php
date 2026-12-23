<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{
    CalendarEra, Centuries, DateFormat, DatesInNumericalForm, Decades, HoursMinutesSecondsSeparator,
    HoursMinutesSeparator, MidnightInNumerals, SingleDigitDaysAndMonths, SingleDigitHours, TimeFormat, WritingDates,
    Years
};
use \SDKRuntime\Models\DTO;

final class DatesAndTimes extends DTO
{
    public CalendarEra $calendar_era;

    public Centuries $centuries;

    public DateFormat $date_format;

    public DatesInNumericalForm $dates_in_numerical_form;

    public Decades $decades;

    public HoursMinutesSecondsSeparator $hours_minutes_seconds_separator;

    public HoursMinutesSeparator $hours_minutes_separator;

    public MidnightInNumerals $midnight_in_numerals;

    public SingleDigitDaysAndMonths $single_digit_days_and_months;

    public SingleDigitHours $single_digit_hours;

    public TimeFormat $time_format;

    public WritingDates $writing_dates;

    public Years $years;
}
