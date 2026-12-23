<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceFormality: string
{
    case DefaultModel = 'default';
    case Formal = 'formal';
    case Informal = 'informal';
    case Less = 'less';
    case More = 'more';
}
