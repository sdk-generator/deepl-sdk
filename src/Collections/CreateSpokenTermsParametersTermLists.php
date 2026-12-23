<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\SpokenTermsListInput;
use \TypedArray\TypedCollection;

final class CreateSpokenTermsParametersTermLists extends TypedCollection
{
    protected SpokenTermsListInput $type;
}
