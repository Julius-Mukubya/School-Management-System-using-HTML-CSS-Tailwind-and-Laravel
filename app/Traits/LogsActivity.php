<?php

namespace App\Traits;

use App\Models\AuditLog;

trait LogsActivity
{
    /**
     * Log an activity to the audit log
     */
    protected function logActivity($action, $description, $tableName = null, $recordId = null, $oldValues = null, $newValues = null)
    {
        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'table_name' => $tableName,
                'record_id' => $recordId,
                'description' => $description,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip(),
                'timestamp' => now(),
            ]);
        } catch (\Exception $e) {
            // Silently fail to not break the application
            \Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }

    /**
     * Log a create action
     */
    protected function logCreate($model, $description = null)
    {
        $modelName = class_basename($model);
        $desc = $description ?? "Created {$modelName}";
        
        $this->logActivity(
            'create',
            $desc,
            $model->getTable(),
            $model->id,
            null,
            $model->toArray()
        );
    }

    /**
     * Log an update action
     */
    protected function logUpdate($model, $description = null)
    {
        $modelName = class_basename($model);
        $desc = $description ?? "Updated {$modelName}";
        
        $this->logActivity(
            'update',
            $desc,
            $model->getTable(),
            $model->id,
            $model->getOriginal(),
            $model->getChanges()
        );
    }

    /**
     * Log a delete action
     */
    protected function logDelete($model, $description = null)
    {
        $modelName = class_basename($model);
        $desc = $description ?? "Deleted {$modelName}";
        
        $this->logActivity(
            'delete',
            $desc,
            $model->getTable(),
            $model->id,
            $model->toArray(),
            null
        );
    }

    /**
     * Log a login action
     */
    protected function logLogin($user)
    {
        $this->logActivity(
            'login',
            "User {$user->name} logged in",
            'users',
            $user->id
        );
    }

    /**
     * Log a logout action
     */
    protected function logLogout($user)
    {
        $this->logActivity(
            'logout',
            "User {$user->name} logged out",
            'users',
            $user->id
        );
    }
}
