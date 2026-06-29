<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Exceptions\InvalidStateTransitionException;
use Modules\Commerce\Support\StateMachine;
use Tests\TestCase;

class StateMachineTest extends TestCase
{
    private function machine(): StateMachine
    {
        return new StateMachine([
            'draft' => ['active', 'archived'],
            'active' => ['archived'],
            'archived' => [],
        ]);
    }

    public function test_allowed_transitions_are_reported(): void
    {
        $this->assertSame(['active', 'archived'], $this->machine()->allowedTransitions('draft'));
        $this->assertSame([], $this->machine()->allowedTransitions('archived'));
        $this->assertSame([], $this->machine()->allowedTransitions('unknown'));
    }

    public function test_can_transition(): void
    {
        $machine = $this->machine();

        $this->assertTrue($machine->canTransition('draft', 'active'));
        $this->assertFalse($machine->canTransition('archived', 'active'));
    }

    public function test_valid_transition_returns_target_state(): void
    {
        $this->assertSame('active', $this->machine()->transition('draft', 'active'));
    }

    public function test_invalid_transition_throws(): void
    {
        $this->expectException(InvalidStateTransitionException::class);
        $this->machine()->transition('archived', 'active');
    }

    public function test_states_lists_every_unique_state(): void
    {
        $states = $this->machine()->states();

        sort($states);
        $this->assertSame(['active', 'archived', 'draft'], $states);
    }
}
