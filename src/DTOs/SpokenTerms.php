<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\SpokenTermsListArray;
use \SDKRuntime\Models\DTO;

final class SpokenTerms extends DTO
{
    public string $creation_time;

    public string $name;

    public string $spoken_terms_id;

    public SpokenTermsListArray $term_lists;
}
