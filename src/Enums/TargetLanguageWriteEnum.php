<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The language for the text improvement.
 *
 * Used by:
 * - TargetLanguageWrite
 */
enum TargetLanguageWriteEnum: string
{
    case De = 'de';
    case En = 'en';
    case EnGB = 'en-GB';
    case EnUS = 'en-US';
    case Es = 'es';
    case Fr = 'fr';
    case It = 'it';
    case Ja = 'ja';
    case Ko = 'ko';
    case Pt = 'pt';
    case PtBR = 'pt-BR';
    case PtPT = 'pt-PT';
    case Zh = 'zh';
    case ZhHans = 'zh-Hans';
}
