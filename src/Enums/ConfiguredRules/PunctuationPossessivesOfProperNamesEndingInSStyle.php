<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum PunctuationPossessivesOfProperNamesEndingInSStyle: string
{
    case AddApostropheOnly = 'add_apostrophe_only';
    case AddApostropheS = 'add_apostrophe_s';
}
