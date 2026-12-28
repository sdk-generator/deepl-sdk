<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum SpellingAndGrammarPassiveVoice: string
{
    case AvoidPassiveVoiceWhenAgentIsKnown = 'avoid_passive_voice_when_agent_is_known';
}
