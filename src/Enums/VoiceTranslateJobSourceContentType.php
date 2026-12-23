<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceTranslateJobSourceContentType: string
{
    case AudioFlac = 'audio/flac';
    case AudioMp4 = 'audio/mp4';
    case AudioMpeg = 'audio/mpeg';
    case AudioOgg = 'audio/ogg';
    case AudioWav = 'audio/wav';
    case AudioWebm = 'audio/webm';
}
