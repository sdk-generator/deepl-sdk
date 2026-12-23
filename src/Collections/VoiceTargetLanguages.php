<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\VoiceTargetLanguagesItem;
use \TypedArray\TypedCollection;

final class VoiceTargetLanguages extends TypedCollection
{
    protected VoiceTargetLanguagesItem $type;
}
