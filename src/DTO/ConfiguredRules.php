<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ConfiguredRules extends DTO
{
    public ConfiguredRulesDatesAndTimes $dates_and_times;

    public ConfiguredRulesFormatting $formatting;

    public ConfiguredRulesNumbers $numbers;

    public ConfiguredRulesPunctuation $punctuation;

    public ConfiguredRulesSpellingAndGrammar $spelling_and_grammar;

    public ConfiguredRulesStyleAndTone $style_and_tone;

    public ConfiguredRulesVocabulary $vocabulary;
}
