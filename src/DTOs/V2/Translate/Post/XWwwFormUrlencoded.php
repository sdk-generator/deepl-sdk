<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Translate\Post;

use \DeepLSDK\Collections\Strings;
use \DeepLSDK\Enums\{
    Formality, ModelType, OutlineDetectionOptionStr, PreserveFormattingOptionStr, SplitSentencesOption,
    TagHandlingOption
};
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class XWwwFormUrlencoded extends DTO
{
    public string $context;

    public bool $enable_beta_languages;

    public Formality $formality;

    public string $glossary_id;

    #[Length(max: 5)]
    public Strings $glossary_ids;

    public Strings $ignore_tags;

    public ModelType $model_type;

    public Strings $non_splitting_tags;

    public OutlineDetectionOptionStr $outline_detection;

    public PreserveFormattingOptionStr $preserve_formatting;

    public bool $show_billed_characters;

    public string $source_lang;

    public SplitSentencesOption $split_sentences;

    public Strings $splitting_tags;

    public string $style_profile_id;

    public TagHandlingOption $tag_handling;

    #[Required]
    public string $target_lang;

    #[Required]
    public Strings $text;

    public string $translation_memory_id;

    #[Range(min: 0, max: 100)]
    public int $translation_memory_threshold;
}
