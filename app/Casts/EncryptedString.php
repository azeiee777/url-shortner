<?php

namespace App\Casts;

use App\Support\Pii;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\ComparesCastableAttributes;
use Illuminate\Database\Eloquent\Model;

/** Like Laravel's "encrypted" cast, but tolerates rows that have not been backfilled yet. */
class EncryptedString implements CastsAttributes, ComparesCastableAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return Pii::decrypt($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return Pii::encrypt($value === null ? null : (string) $value);
    }

    /** Ciphertext differs on every write, so compare what it contains. */
    public function compare(Model $model, string $key, mixed $firstValue, mixed $secondValue): bool
    {
        return Pii::decrypt($firstValue) === Pii::decrypt($secondValue);
    }
}
