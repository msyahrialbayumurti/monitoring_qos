<?php

namespace App\Services;

use App\Models\QosMeasurement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QosMeasurementDeletionService
{
    public function deleteHistory(Request $request): int
    {
        $user = $request->user();

        if (! $user || ! $user->school_id) {
            return 0;
        }

        $query = QosMeasurement::query()
            ->where('school_id', $user->school_id)
            ->whereNull('history_deleted_at');

        if (! $request->boolean('delete_all')) {
            $query->whereIn('id', $this->selectedIds($request));
        }

        return $query->update([
            'history_deleted_at' => now(),
        ]);
    }

    public function dismissNotifications(Request $request): int
    {
        $user = $request->user();

        if (! $user || ! $user->school_id) {
            return 0;
        }

        $query = QosMeasurement::query()
            ->where('school_id', $user->school_id);

        if (! $request->boolean('delete_all')) {
            $query->whereIn('id', $this->selectedIds($request));
        }

        $measurementIds = $query->pluck('id');

        if ($measurementIds->isEmpty()) {
            return 0;
        }

        $now = now();
        $rows = $measurementIds
            ->map(fn (int $measurementId) => [
                'user_id' => $user->id,
                'measurement_id' => $measurementId,
                'dismissed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        $dismissed = 0;

        foreach (array_chunk($rows, 500) as $chunk) {
            $dismissed += DB::table('notification_dismissals')
                ->insertOrIgnore($chunk);
        }

        return $dismissed;
    }

    private function selectedIds(Request $request): array
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ], [
            'ids.required' => 'Pilih minimal satu data yang ingin dihapus.',
            'ids.min' => 'Pilih minimal satu data yang ingin dihapus.',
        ]);

        return array_values(array_unique(array_map('intval', $validated['ids'])));
    }
}
