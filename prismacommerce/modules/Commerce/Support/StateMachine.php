<?php

namespace Modules\Commerce\Support;

use Modules\Commerce\Exceptions\InvalidStateTransitionException;

/**
 * Generic, persistence-free state machine runner. Commerce modules (e.g. order,
 * payment) declare their own transition maps and use this to validate moves.
 * The kernel only provides the runner — no domain states are defined here.
 */
final readonly class StateMachine
{
    /**
     * @param  array<string, array<int, string>>  $transitions  Map of state => allowed next states.
     */
    public function __construct(
        private array $transitions,
    ) {}

    /**
     * @return array<int, string>
     */
    public function states(): array
    {
        $states = array_keys($this->transitions);

        foreach ($this->transitions as $targets) {
            foreach ($targets as $target) {
                $states[] = $target;
            }
        }

        return array_values(array_unique($states));
    }

    /**
     * @return array<int, string>
     */
    public function allowedTransitions(string $from): array
    {
        return $this->transitions[$from] ?? [];
    }

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, $this->allowedTransitions($from), true);
    }

    /**
     * Validate and return the target state, or throw when the move is illegal.
     */
    public function transition(string $from, string $to): string
    {
        if (! $this->canTransition($from, $to)) {
            throw InvalidStateTransitionException::between($from, $to);
        }

        return $to;
    }
}
