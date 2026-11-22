<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

/**
 * أي تغيير في الحقول الحساسة بيتسجّل في audit_logs (القديم والجديد ومين عمله).
 * الموديل بيحدد الحقول بـ auditedAttributes(): ['الحقل' => 'اسم الحدث'].
 */
trait AuditsChanges
{
    public function auditedAttributes(): array
    {
        return [];
    }

    public static function bootAuditsChanges(): void
    {
        static::updated(function ($model) {
            foreach ($model->auditedAttributes() as $attribute => $action) {
                if ($model->wasChanged($attribute)) {
                    AuditLog::record(
                        $action,
                        $model,
                        [$attribute => $model->getOriginal($attribute)],
                        [$attribute => $model->getAttribute($attribute)],
                    );
                }
            }
        });
    }
}
