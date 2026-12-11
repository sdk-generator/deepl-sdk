<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The target language the style rule list applies to. Codes are matched case-insensitively;
 * the response returns the canonical form (for example `de-CH`).
 *
 * A root code (for example `en`) applies to that language and all of its variants. A variant
 * code (for example `en-GB`) applies only when `target_lang` is that variant.
 *
 * Variant lists for `de-CH`, `fr-CA`, `pt-BR`, and `pt-PT` are generally available. Variant
 * lists for `de-DE`, `en-GB`, `en-US`, `es-419`, `es-ES`, `fr-FR`, `zh-Hans`, and `zh-Hant`
 * are in beta. The current list and the status of each language are returned by
 * [`GET /v3/languages?resource=style_rules&include=beta`](/docs/languages/using-the-languages-api).
 *
 * Used by:
 * - StyleRuleLanguage
 */
enum RuleLanguageEnum: string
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
    case Th = 'th';
    case Tr = 'tr';
    case Uk = 'uk';
    case Vi = 'vi';
    case Zh = 'zh';
    case ZhHans = 'zh-Hans';
    case ZhHant = 'zh-Hant';
}
