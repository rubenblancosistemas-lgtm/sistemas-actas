<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            ActivityLog::log(
                'create',
                "Se creó un nuevo registro de " . class_basename($model),
                class_basename($model),
                $model->id,
                $model->toArray()
            );
        });

        static::updated(function ($model) {
            ActivityLog::log(
                'update',
                "Se actualizó un registro de " . class_basename($model),
                class_basename($model),
                $model->id,
                [
                    'old' => $model->getOriginal(),
                    'new' => $model->getChanges(),
                ]
            );
        });

        static::deleted(function ($model) {
            ActivityLog::log(
                'delete',
                "Se eliminó un registro de " . class_basename($model),
                class_basename($model),
                $model->id,
                $model->toArray()
            );
        });
    }
}