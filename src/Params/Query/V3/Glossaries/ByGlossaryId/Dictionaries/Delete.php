<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\Glossaries\ByGlossaryId\Dictionaries;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'source_lang',
        'target_lang',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public \DeepLSDK\Enums\SourceLanguage\GlossaryEnum $source_lang;
    public \DeepLSDK\Enums\TargetLanguage\MultilingualGlossaryEnum $target_lang;

    public function __construct(\DeepLSDK\Enums\SourceLanguage\GlossaryEnum $source_lang, \DeepLSDK\Enums\TargetLanguage\MultilingualGlossaryEnum $target_lang)
    {
        $this->source_lang = $source_lang;
        $this->target_lang = $target_lang;
        $this->validateLevel('request');
    }
}
