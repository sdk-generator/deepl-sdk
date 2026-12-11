<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\SourceLanguage;

/**
 * The source language of the audio stream. It can be left empty or must be one of the supported Voice API source languages and comply with IETF BCP 47 language tags.
 * Note: Some source transcription languages are provided through external service partners. See the [supported languages table](/docs/voice/supported-voice-languages) for details.
 *
 * Used by:
 * - VoiceSourceLanguage
 */
enum VoiceEnum: string
{
    case Ar = 'ar';
    case Bg = 'bg';
    case Bn = 'bn';
    case Ca = 'ca';
    case Cs = 'cs';
    case Da = 'da';
    case De = 'de';
    case El = 'el';
    case En = 'en';
    case Es = 'es';
    case Et = 'et';
    case Fi = 'fi';
    case Fr = 'fr';
    case Ga = 'ga';
    case Gl = 'gl';
    case He = 'he';
    case Hi = 'hi';
    case Hr = 'hr';
    case Hu = 'hu';
    case Id = 'id';
    case It = 'it';
    case Ja = 'ja';
    case Ko = 'ko';
    case Lt = 'lt';
    case Lv = 'lv';
    case Ms = 'ms';
    case Mt = 'mt';
    case Nb = 'nb';
    case Nl = 'nl';
    case Pl = 'pl';
    case Pt = 'pt';
    case Ro = 'ro';
    case Ru = 'ru';
    case Sk = 'sk';
    case Sl = 'sl';
    case Sv = 'sv';
    case Ta = 'ta';
    case Th = 'th';
    case Tl = 'tl';
    case Tr = 'tr';
    case Uk = 'uk';
    case Vi = 'vi';
    case Zh = 'zh';
}
