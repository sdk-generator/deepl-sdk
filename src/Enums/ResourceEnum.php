<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Used by:
 * - V3.Languages.Get.Query.Resource
 * - V3.Languages.Resources.Get.ResponseItem.Name
 */
enum ResourceEnum: string
{
    case Glossary = 'glossary';
    case StyleRules = 'style_rules';
    case TranslateDocument = 'translate_document';
    case TranslateText = 'translate_text';
    case TranslationMemory = 'translation_memory';
    case Voice = 'voice';
    case Write = 'write';
}
