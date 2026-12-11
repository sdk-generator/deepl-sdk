<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\TargetLanguage;

/**
 * The language in which the target texts in the dictionary are specified. Besides the base languages, the
 * target can be one of these variants: `de-CH`, `de-DE`, `en-GB`, `en-US`, `es-419`, `es-ES`, `fr-CA`,
 * `fr-FR`, `pt-BR`, `pt-PT`, `zh-Hans`, or `zh-Hant`. Source languages are always base languages. The current
 * list is returned by `GET /v3/languages?resource=glossary`.
 *
 * A dictionary with a base target, such as `de`, applies when translating into that language and any of its
 * variants. A dictionary with a variant target, such as `de-CH`, applies only when translating into that
 * exact variant.
 *
 * Within one glossary, each language family uses either the base language or its variants as targets, not
 * both. For example, `de-CH` and `de-DE` can be combined, but `de` and `de-DE` cannot. Adding a dictionary
 * that breaks this rule returns a 400 error.
 *
 * Used by:
 * - MultilingualGlossaryTargetLanguage
 */
enum MultilingualGlossaryEnum: string
{
    case Ar = 'ar';
    case Bg = 'bg';
    case Cs = 'cs';
    case Da = 'da';
    case De = 'de';
    case DeCH = 'de-CH';
    case DeDE = 'de-DE';
    case El = 'el';
    case En = 'en';
    case EnGB = 'en-GB';
    case EnUS = 'en-US';
    case Es = 'es';
    case Es419 = 'es-419';
    case EsES = 'es-ES';
    case Et = 'et';
    case Fi = 'fi';
    case Fr = 'fr';
    case FrCA = 'fr-CA';
    case FrFR = 'fr-FR';
    case He = 'he';
    case Hu = 'hu';
    case Id = 'id';
    case It = 'it';
    case Ja = 'ja';
    case Ko = 'ko';
    case Lt = 'lt';
    case Lv = 'lv';
    case Nb = 'nb';
    case Nl = 'nl';
    case Pl = 'pl';
    case Pt = 'pt';
    case PtBR = 'pt-BR';
    case PtPT = 'pt-PT';
    case Ro = 'ro';
    case Ru = 'ru';
    case Sk = 'sk';
    case Sl = 'sl';
    case Sv = 'sv';
    case Tr = 'tr';
    case Uk = 'uk';
    case Vi = 'vi';
    case Zh = 'zh';
    case ZhHans = 'zh-Hans';
    case ZhHant = 'zh-Hant';
}
