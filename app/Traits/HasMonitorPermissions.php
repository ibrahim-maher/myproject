<?php
// File: app/Traits/HasMonitorPermissions.php

namespace App\Traits;

trait HasMonitorPermissions
{
    /**
     * Check if the monitor can view guests.
     */
    public function canViewGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if the monitor can export data.
     */
    public function canExportData(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if the monitor can view detailed reports.
     */
    public function canViewReports(): bool
    {
        return $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can manage guest messages.
     */
    public function canManageGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can delete guest messages.
     */
    public function canDeleteGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can publish/unpublish guest messages.
     */
    public function canPublishGuests(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can mark messages as read/unread.
     */
    public function canMarkMessages(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }

    /**
     * Check if monitor can perform bulk operations.
     */
    public function canBulkOperations(): bool
    {
        return $this->hasRole('monitor') || $this->hasRole('supervisor');
    }
}
