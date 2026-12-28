<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Translate;

use \DeepLSDK\Collections\Strings;
use \DeepLSDK\Enums\{Formality, ModelType, SplitSentencesOption, TagHandlingOption, TagHandlingVersionOption};
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $context;

    public Strings $custom_instructions;

    public bool $enable_beta_languages;

    public Formality $formality;

    public string $glossary_id;

    #[Length(max: 5)]
    public Strings $glossary_ids;

    public Strings $ignore_tags;

    public ModelType $model_type;

    public Strings $non_splitting_tags;

    public bool $outline_detection;

    public bool $preserve_formatting;

    public bool $show_billed_characters;

    public string $source_lang;

    public SplitSentencesOption $split_sentences;

    public Strings $splitting_tags;

    public string $style_id;

    public string $style_profile_id;

    public TagHandlingOption $tag_handling;

    public TagHandlingVersionOption $tag_handling_version;

    #[Required]
    public string $target_lang;

    #[Required]
    public Strings $text;

    public string $translation_memory_id;

    #[Range(min: 0, max: 100)]
    public int $translation_memory_threshold;
}
