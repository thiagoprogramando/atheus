<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\User;

class BudgetPolicy {

    public function view(User $user, Budget $budget): bool {
        return $this->role($user, $budget) !== null;
    }

    public function edit(User $user, Budget $budget): bool {
        return in_array($this->role($user, $budget), ['owner', 'editor'], true);
    }

    public function manage(User $user, Budget $budget): bool {
        return $this->role($user, $budget) === 'owner';
    }

    private function role(User $user, Budget $budget): ?string {
        return $budget->users()->where('users.id', $user->id)->first()?->pivot->role;
    }
}