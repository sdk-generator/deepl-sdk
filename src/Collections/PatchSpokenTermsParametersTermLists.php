<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\SpokenTermsListInput;
use \TypedArray\TypedCollection;

final class PatchSpokenTermsParametersTermLists extends TypedCollection
{
    protected SpokenTermsListInput $type;
}
