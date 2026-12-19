<?php

namespace App\Policies;

use App\Models\Quote;
use App\Models\User;

class QuotePolicy
{
    /**
     * Only the author may edit a quote (FR-06).
     */
    public function update(User $user, Quote $quote): bool
    {
        return $quote->user()->is($user);
    }

    /**
     * Only the author may delete a quote (FR-07).
     */
    public function delete(User $user, Quote $quote): bool
    {
        return $quote->user()->is($user);
    }

    /**
     * Anyone logged in may mark a quote as "Inspired me", except its author (FR-12).
     */
    public function inspire(User $user, Quote $quote): bool
    {
        return ! $quote->user()->is($user);
    }
}
