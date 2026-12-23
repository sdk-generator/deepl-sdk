<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\CreateSpokenTermsParametersTermLists;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateSpokenTermsParameters extends DTO
{
    #[Required, Length(max: 1024)]
    public string $name;

    #[Required]
    public CreateSpokenTermsParametersTermLists $term_lists;
}
