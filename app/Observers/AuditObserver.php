<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    private const EXCLUDED_COLUMNS = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function created(Model $model): void
    {
        $this->writeLog($model, 'created', $this->formatSnapshotChanges($model->getAttributes(), true));
    }

    public function updated(Model $model): void
    {
        $nonExcludedDirty = array_diff_key($model->getDirty(), array_flip(self::EXCLUDED_COLUMNS));
        if ($nonExcludedDirty === []) {
            return;
        }

        $changes = [];
        foreach ($nonExcludedDirty as $column => $newValue) {
            $changes[$column] = [
                'old' => $model->getOriginal($column),
                'new' => $newValue,
            ];
        }

        $this->writeLog($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        $this->writeLog($model, 'deleted', $this->formatSnapshotChanges($model->getAttributes(), false));
    }

    public function restored(Model $model): void
    {
        $this->writeLog($model, 'restored', $this->formatSnapshotChanges($model->getAttributes(), true));
    }

    private function formatSnapshotChanges(array $attributes, bool $isCreated): array
    {
        $changes = [];

        foreach ($attributes as $column => $value) {
            if (in_array($column, self::EXCLUDED_COLUMNS, true)) {
                continue;
            }

            $changes[$column] = $isCreated
                ? ['old' => null, 'new' => $value]
                : ['old' => $value, 'new' => null];
        }

        return $changes;
    }

    private function writeLog(Model $model, string $action, array $changes): void
    {
        $entity = strtolower(class_basename($model));

        Log::channel('audit')->info("{$entity}.{$action}", [
            'user_id' => rescue(fn () => auth('api')->id(), null, false),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}