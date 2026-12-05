<?php
namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

trait RecoverableDeletion
{
    use SoftDeletes;

    public static function bootRecoverableDeletion(): void
    {
        static::deleted(fn ($record) => $record->recordDeletionAction('deleted'));
        static::restored(fn ($record) => $record->recordDeletionAction('restored'));
    }

    public function delete()
    {
        return DB::transaction(fn () => parent::delete());
    }

    public function forceDelete()
    {
        throw new \LogicException('Permanent deletion is disabled for recoverable records.');
    }

    protected function recordDeletionAction(string $action): void
    {
        DB::table('record_deletion_events')->insert([
            'record_type' => $this->getTable(), 'record_id' => $this->getKey(),
            'actor_id' => auth()->id(), 'action' => $action,
            'reason' => $action === 'deleted' ? mb_substr((string) request()->input('reason', ''), 0, 500) : null,
            'created_at' => now(),
        ]);
    }
}
