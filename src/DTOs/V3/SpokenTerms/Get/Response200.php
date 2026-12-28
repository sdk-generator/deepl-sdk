<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\SpokenTerms\Get;

use \DeepLSDK\Collections\SpokenTermsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public SpokenTermsArray $spoken_terms;
}
