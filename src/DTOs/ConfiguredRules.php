<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\DTOs\ConfiguredRules\{
    DatesAndTimes, Formatting, Numbers, Punctuation, SpellingAndGrammar, StyleAndTone, Vocabulary
};
use \SDKRuntime\Models\DTO;

final class ConfiguredRules extends DTO
{
    public DatesAndTimes $dates_and_times;

    public Formatting $formatting;

    public Numbers $numbers;

    public Punctuation $punctuation;

    public SpellingAndGrammar $spelling_and_grammar;

    public StyleAndTone $style_and_tone;

    public Vocabulary $vocabulary;
}
