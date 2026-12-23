<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\VoiceTargetLanguages\Item;
use \TypedArray\TypedCollection;

final class VoiceTargetLanguages extends TypedCollection
{
    protected Item $type;
}
