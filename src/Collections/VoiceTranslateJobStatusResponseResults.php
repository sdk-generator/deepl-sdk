<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\VoiceTranslateJobTargetResult;
use \TypedArray\TypedCollection;

final class VoiceTranslateJobStatusResponseResults extends TypedCollection
{
    protected VoiceTranslateJobTargetResult $type;
}
