<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum SpellingAndGrammarAccentsWithSubjectVerbInversion: string
{
    case UseAcuteAccent = 'use_acute_accent';
    case UseGraveAccent = 'use_grave_accent';
}
