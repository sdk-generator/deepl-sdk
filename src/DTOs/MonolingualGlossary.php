<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\{GlossarySourceLanguage, GlossaryTargetLanguage};
use \SDKRuntime\Models\DTO;

final class MonolingualGlossary extends DTO
{
    public string $creation_time;

    public int $entry_count;

    public string $glossary_id;

    public string $name;

    public bool $ready;

    public GlossarySourceLanguage $source_lang;

    public GlossaryTargetLanguage $target_lang;
}
