<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\SpokenTermsList;
use \TypedArray\TypedCollection;

final class SpokenTermsListArray extends TypedCollection
{
    protected SpokenTermsList $type;
}
