<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ActivityLogger
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public static function log(
        string $eventType,
        string $title,
        ?string $description = null,
        Authenticatable|Model|null $user = null,
        ?Model $subject = null,
        array $properties = []
    ): ?ActivityLog {
        if (! Schema::hasTable('activity_logs')) {
            return null;
        }

        $actor = $user;

        if ($actor instanceof Model && ! $actor instanceof Authenticatable) {
            $subject = $actor;
            $actor = auth()->user();
        }

        return ActivityLog::query()->create([
            'user_id' => $actor?->getAuthIdentifier(),
            'event_type' => $eventType,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'title' => $title,
            'description' => $description,
            'properties' => $properties,
        ]);
    }

    public static function residentLabel(?string $tower, ?string $unit, string $name): string
    {
        $location = self::locationLabel($tower, $unit);

        if ($location === null) {
            return $name;
        }

        return sprintf('%s (%s)', $name, $location);
    }

    public static function locationLabel(?string $tower, ?string $unit): ?string
    {
        $parts = array_filter([$tower, $unit]);

        if ($parts === []) {
            return null;
        }

        return implode(' - ', $parts);
    }
}
