<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Passive Voice
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Passive_voice
 */
enum PassiveVoiceEnum: string
{
    case AvoidPassiveVoiceWhenAgentIsKnown = 'avoid_passive_voice_when_agent_is_known';
}
