<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceSourceMediaContentType: string
{
    case AudioAuto = 'audio/auto';
    case AudioFlac = 'audio/flac';
    case AudioMpeg = 'audio/mpeg';
    case AudioOgg = 'audio/ogg';
    case AudioOggCodecsFlac = 'audio/ogg;codecs=flac';
    case AudioOggCodecsOpus = 'audio/ogg;codecs=opus';
    case AudioPcmEncodingAlawRate8000 = 'audio/pcm;encoding=alaw;rate=8000';
    case AudioPcmEncodingS16leRate16000 = 'audio/pcm;encoding=s16le;rate=16000';
    case AudioPcmEncodingS16leRate44100 = 'audio/pcm;encoding=s16le;rate=44100';
    case AudioPcmEncodingS16leRate48000 = 'audio/pcm;encoding=s16le;rate=48000';
    case AudioPcmEncodingS16leRate8000 = 'audio/pcm;encoding=s16le;rate=8000';
    case AudioPcmEncodingUlawRate8000 = 'audio/pcm;encoding=ulaw;rate=8000';
    case AudioWebm = 'audio/webm';
    case AudioWebmCodecsOpus = 'audio/webm;codecs=opus';
    case AudioXMatroska = 'audio/x-matroska';
    case AudioXMatroskaCodecsAac = 'audio/x-matroska;codecs=aac';
    case AudioXMatroskaCodecsFlac = 'audio/x-matroska;codecs=flac';
    case AudioXMatroskaCodecsMp3 = 'audio/x-matroska;codecs=mp3';
    case AudioXMatroskaCodecsOpus = 'audio/x-matroska;codecs=opus';
}
