<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceTargetMediaVoice: string
{
    case Female = 'female';
    case Male = 'male';
    case MatchModel = 'match';
}
