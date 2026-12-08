<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\Glossaries\ByGlossaryId\Dictionaries;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'source_lang',
        'target_lang',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'source_lang' => 'source_lang',
            'target_lang' => 'target_lang',
        ],
    ];

    public \DeepLSDK\Enums\Glossary\SourceLanguage $source_lang;
    public \DeepLSDK\Enums\MultilingualGlossary\TargetLanguage $target_lang;

    public function __construct(\DeepLSDK\Enums\Glossary\SourceLanguage $source_lang, \DeepLSDK\Enums\MultilingualGlossary\TargetLanguage $target_lang)
    {
        $this->source_lang = $source_lang;
        $this->target_lang = $target_lang;
        $this->validateLevel('request');
    }
}
