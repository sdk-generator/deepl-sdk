<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\VoiceTargetMediaLanguagesItem;
use \TypedArray\TypedCollection;

final class VoiceTargetMediaLanguages extends TypedCollection
{
    protected VoiceTargetMediaLanguagesItem $type;
}
