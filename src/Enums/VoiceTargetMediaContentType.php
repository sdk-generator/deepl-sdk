<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceTargetMediaContentType: string
{
    case AudioFlac = 'audio/flac';
    case AudioOgg = 'audio/ogg';
    case AudioOggCodecsFlac = 'audio/ogg;codecs=flac';
    case AudioOggCodecsOpus = 'audio/ogg;codecs=opus';
    case AudioOpus = 'audio/opus';
    case AudioPcmEncodingAlawRate8000 = 'audio/pcm;encoding=alaw;rate=8000';
    case AudioPcmEncodingS16leRate16000 = 'audio/pcm;encoding=s16le;rate=16000';
    case AudioPcmEncodingS16leRate24000 = 'audio/pcm;encoding=s16le;rate=24000';
    case AudioPcmEncodingUlawRate8000 = 'audio/pcm;encoding=ulaw;rate=8000';
    case AudioWebm = 'audio/webm';
    case AudioWebmCodecsOpus = 'audio/webm;codecs=opus';
    case AudioXMatroskaCodecsAac = 'audio/x-matroska;codecs=aac';
    case AudioXMatroskaCodecsFlac = 'audio/x-matroska;codecs=flac';
    case AudioXMatroskaCodecsOpus = 'audio/x-matroska;codecs=opus';
    case VideoMp2tCodecsAac = 'video/mp2t;codecs=aac';
    case VideoMp2tCodecsOpus = 'video/mp2t;codecs=opus';
}
