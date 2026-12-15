<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        $newValues = $this->safeValues($model->getAttributes());

        if ($newValues === []) {
            return;
        }

        AuditLog::create([
            'action' => $this->modelName($model).'.created',
            'old_value' => null,
            'new_value' => $newValues,
            'user_id' => auth()->id(),
            'auditable_type' => $model->getMorphClass(),
            'auditable_id' => $model->getKey(),
        ]);
    }

    public function updated(Model $model): void
    {
        $newValues = $this->safeValues($model->getChanges());

        if ($newValues === []) {
            return;
        }

        $oldValues = [];

        foreach (array_keys($newValues) as $key) {
            $oldValues[$key] = $model->getRawOriginal($key);
        }

        AuditLog::create([
            'action' => $this->modelName($model).'.updated',
            'old_value' => $oldValues,
            'new_value' => $newValues,
            'user_id' => auth()->id(),
            'auditable_type' => $model->getMorphClass(),
            'auditable_id' => $model->getKey(),
        ]);
    }

    private function safeValues(array $values): array
    {
        $excludedFields = [
            'id',
            'password',
            'remember_token',
            'api_token',
            'created_at',
            'updated_at',
        ];

        return collect($values)
            ->except($excludedFields)
            ->all();
    }

    private function modelName(Model $model): string
    {
        return strtolower(class_basename($model));
    }
}
