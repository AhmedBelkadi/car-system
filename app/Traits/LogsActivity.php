<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->logActivity('created');
        });

        static::updated(function ($model) {
            $model->logActivity('updated');
        });

        static::deleted(function ($model) {
            $model->logActivity('deleted');
        });
    }

    public function logActivity($action)
    {
        // If this is a User model being created, use its own ID
        $userId = (get_class($this) === 'App\Models\User' && $action === 'created')
            ? $this->id
            : (auth()->id() ?? 1); // Fallback to ID 1 (admin) if no authenticated user

        ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $this->getActivityDescription($action),
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'properties' => $this->getActivityProperties()
        ]);
    }

    protected function getActivityDescription($action)
    {
        $modelName = class_basename($this);
        return ucfirst($action) . " {$modelName} #{$this->id}";
    }

    protected function getActivityProperties()
    {
        return $this->getChanges();
    }
} 