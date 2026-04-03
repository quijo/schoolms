<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    protected $causedBy = null;
    protected $subject = null;
    protected $description = null;
    protected $properties = [];

    /**
     * Set the causer (user who performed the action).
     */
    public function causedBy(?Model $causer = null): self
    {
        $this->causedBy = $causer ?? auth()->user();
        return $this;
    }

    /**
     * Set the subject (model being acted upon).
     */
    public function performedOn(?Model $subject = null): self
    {
        $this->subject = $subject;
        return $this;
    }

    /**
     * Set additional properties to log.
     */
    public function withProperties(array $properties): self
    {
        $this->properties = $properties;
        return $this;
    }

    /**
     * Log an activity.
     */
    public function log(string $description = 'activity'): ?ActivityLog
    {
        if (!$this->subject) {
            return null;
        }

        return ActivityLog::create([
            'description' => $description,
            'subject_id' => $this->subject->getKey(),
            'subject_type' => get_class($this->subject),
            'causer_id' => $this->causedBy?->getKey(),
            'causer_type' => $this->causedBy ? get_class($this->causedBy) : null,
            'properties' => !empty($this->properties) ? $this->properties : null,
        ]);
    }

    /**
     * Reset the logger.
     */
    public function reset(): self
    {
        $this->causedBy = null;
        $this->subject = null;
        $this->description = null;
        $this->properties = [];
        return $this;
    }
}
