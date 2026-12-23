<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\ListSpokenTermsResponse200SpokenTerms;
use \SDKRuntime\Models\DTO;

final class ListSpokenTermsResponse200 extends DTO
{
    public ListSpokenTermsResponse200SpokenTerms $spoken_terms;
}
