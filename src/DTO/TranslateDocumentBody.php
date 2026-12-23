<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\Strings;
use \DeepLSDK\Enums\Formality;
use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\{Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class TranslateDocumentBody extends DTO
{
    public string $custom_instructions;

    public bool $enable_beta_languages;

    public bool $enable_quality_evaluation;

    public bool $enable_watermark;

    #[Required]
    public string|UploadedFileInterface $file;

    public string $filename;

    public Formality $formality;

    public string $glossary_id;

    #[Items(max: 5)]
    public Strings $glossary_ids;

    public string $input_conversion_options;

    public string $output_format;

    public string $source_lang;

    public string $style_id;

    public string $style_profile_id;

    #[Required]
    public string $target_lang;

    public string $translation_memory_id;

    #[Range(min: 0, max: 100)]
    public int $translation_memory_threshold;
}
