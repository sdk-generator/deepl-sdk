<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\VoiceTargetMediaLanguages\Item;
use \TypedArray\TypedCollection;

final class VoiceTargetMediaLanguages extends TypedCollection
{
    protected Item $type;
}
