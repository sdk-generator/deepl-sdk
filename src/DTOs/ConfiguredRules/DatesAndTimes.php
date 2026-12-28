<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{
    DatesAndTimesCalendarEra, DatesAndTimesCenturies, DatesAndTimesDateFormat, DatesAndTimesDatesInNumericalForm,
    DatesAndTimesDecades, DatesAndTimesHoursMinutesSecondsSeparator, DatesAndTimesHoursMinutesSeparator,
    DatesAndTimesMidnightInNumerals, DatesAndTimesSingleDigitDaysAndMonths, DatesAndTimesSingleDigitHours,
    DatesAndTimesTimeFormat, DatesAndTimesWritingDates, DatesAndTimesYears
};
use \SDKRuntime\Models\DTO;

final class DatesAndTimes extends DTO
{
    public DatesAndTimesCalendarEra $calendar_era;

    public DatesAndTimesCenturies $centuries;

    public DatesAndTimesDateFormat $date_format;

    public DatesAndTimesDatesInNumericalForm $dates_in_numerical_form;

    public DatesAndTimesDecades $decades;

    public DatesAndTimesHoursMinutesSecondsSeparator $hours_minutes_seconds_separator;

    public DatesAndTimesHoursMinutesSeparator $hours_minutes_separator;

    public DatesAndTimesMidnightInNumerals $midnight_in_numerals;

    public DatesAndTimesSingleDigitDaysAndMonths $single_digit_days_and_months;

    public DatesAndTimesSingleDigitHours $single_digit_hours;

    public DatesAndTimesTimeFormat $time_format;

    public DatesAndTimesWritingDates $writing_dates;

    public DatesAndTimesYears $years;
}
