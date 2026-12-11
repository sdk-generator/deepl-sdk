<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The feature identifier, corresponding to keys in the `features` object returned by `GET /v3/languages`.
 *
 * Used by:
 * - V3.Languages.Resources.Get.ResponseItem.FeaturesItem.Name
 */
enum NameEnum: string
{
    case AutoDetection = 'auto_detection';
    case Formality = 'formality';
    case Glossary = 'glossary';
    case SpokenTerms = 'spoken_terms';
    case StyleRules = 'style_rules';
    case TagHandling = 'tag_handling';
    case Tone = 'tone';
    case Transcription = 'transcription';
    case TranslatedSpeech = 'translated_speech';
    case TranslationMemory = 'translation_memory';
    case WritingStyle = 'writing_style';
}
