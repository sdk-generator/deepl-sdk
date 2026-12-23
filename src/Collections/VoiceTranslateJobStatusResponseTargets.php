<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\VoiceTranslateJobTargetResponse;
use \TypedArray\TypedCollection;

final class VoiceTranslateJobStatusResponseTargets extends TypedCollection
{
    protected VoiceTranslateJobTargetResponse $type;
}
