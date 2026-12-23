<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceTranslateJobTargetOutputType: string
{
    case ApplicationXSubrip = 'application/x-subrip';
    case AudioFlac = 'audio/flac';
    case AudioOggCodecsFlac = 'audio/ogg;codecs=flac';
    case AudioOggCodecsOpus = 'audio/ogg;codecs=opus';
    case AudioOpus = 'audio/opus';
    case AudioPcmEncodingAlawRate8000 = 'audio/pcm;encoding=alaw;rate=8000';
    case AudioPcmEncodingS16leRate16000 = 'audio/pcm;encoding=s16le;rate=16000';
    case AudioPcmEncodingS16leRate24000 = 'audio/pcm;encoding=s16le;rate=24000';
    case AudioPcmEncodingUlawRate8000 = 'audio/pcm;encoding=ulaw;rate=8000';
    case AudioWebmCodecsOpus = 'audio/webm;codecs=opus';
    case AudioXMatroskaCodecsAac = 'audio/x-matroska;codecs=aac';
    case AudioXMatroskaCodecsFlac = 'audio/x-matroska;codecs=flac';
    case AudioXMatroskaCodecsOpus = 'audio/x-matroska;codecs=opus';
    case AudioXMatroskaCodecsPcmS16leRate16000 = 'audio/x-matroska;codecs=pcm_s16le;rate=16000';
    case AudioXMatroskaCodecsPcmS16leRate24000 = 'audio/x-matroska;codecs=pcm_s16le;rate=24000';
    case TextPlain = 'text/plain';
    case VideoMp2tCodecsAac = 'video/mp2t;codecs=aac';
    case VideoMp2tCodecsOpus = 'video/mp2t;codecs=opus';
}
