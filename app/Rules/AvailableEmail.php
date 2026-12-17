<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Uniqueness check for encrypted addresses. Deleted accounts keep their address reserved. */
class AvailableEmail implements ValidationRule
{
    public function __construct(private ?int $ignoreId = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $taken = User::withTrashed()->whereEmailIs((string) $value)
            ->when($this->ignoreId, fn ($query) => $query->whereKeyNot($this->ignoreId))->exists();
        if ($taken) {
            $fail('The email has already been taken.');
        }
    }
}
