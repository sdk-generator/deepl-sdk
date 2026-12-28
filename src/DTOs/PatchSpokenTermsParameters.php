<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\SpokenTermsListInputArray;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PatchSpokenTermsParameters extends DTO
{
    #[Length(max: 1024)]
    public string $name;

    public SpokenTermsListInputArray $term_lists;
}
