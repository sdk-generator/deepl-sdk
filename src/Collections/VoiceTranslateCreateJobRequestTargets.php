<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\VoiceTranslateJobTargetRequest;
use \TypedArray\TypedCollection;

final class VoiceTranslateCreateJobRequestTargets extends TypedCollection
{
    protected VoiceTranslateJobTargetRequest $type;
}
