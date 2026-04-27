<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AvailableSlotListRequest;
use App\Models\Booking;
use App\Models\DoctorSlot;
use App\Models\Treatment;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class AvailableSlotController extends Controller
{
    public function index(AvailableSlotListRequest $request): JsonResponse
    {
        $treatment = Treatment::with('users')->findOrFail($request->treatment_id);

        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfDay();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->addDay()->endOfDay();

        $doctorIdForCache = $request->doctor_id ?? 'all';

        $cacheKey = 'available_slots:'
            . 'treatment_' . $request->treatment_id
            . ':doctor_' . $doctorIdForCache
            . ':start_' . $startDate->toDateString()
            . ':end_' . $endDate->toDateString();

        $response = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($request, $treatment, $startDate, $endDate) {
            $userIds = $treatment->users()->pluck('users.id');

            if ($request->filled('doctor_id')) {
                $doctorId = (int) $request->doctor_id;

                if (! $userIds->contains($doctorId)) {
                    return [
                        'status' => 422,
                        'message' => 'Selected doctor is not assigned to this treatment.',
                        'data' => [],
                    ];
                }

                $userIds = collect([$doctorId]);
            }

            $doctorSlots = DoctorSlot::query()
                ->whereIn('user_id', $userIds)
                ->whereBetween('slot_date', [
                    $startDate->toDateString(),
                    $endDate->toDateString(),
                ])
                ->orderBy('slot_date')
                ->orderBy('start_time')
                ->get();

            $bookings = Booking::query()
                ->whereIn('user_id', $userIds)
                ->where('is_cancelled', false)
                ->whereBetween('start_date_time', [$startDate, $endDate])
                ->get()
                ->groupBy('user_id');

            $duration = (int) $treatment->duration;
            $result = [];

            foreach ($doctorSlots as $slot) {
                $date = Carbon::parse($slot->slot_date)->toDateString();

                $windowStart = Carbon::parse($date . ' ' . $slot->start_time);
                $windowEnd = Carbon::parse($date . ' ' . $slot->end_time);

                $currentStart = $windowStart->copy();

                while ($currentStart->copy()->addMinutes($duration)->lte($windowEnd)) {
                    $currentEnd = $currentStart->copy()->addMinutes($duration);
                    $userBookings = $bookings->get($slot->user_id, collect());

                    $isBlocked = $userBookings->contains(function ($booking) use ($currentStart, $currentEnd) {
                        return $currentStart->lt(Carbon::parse($booking->end_date_time))
                            && $currentEnd->gt(Carbon::parse($booking->start_date_time));
                    });

                    if (! $isBlocked) {
                        $dateKey = $currentStart->toDateString();
                        $timeKey = $currentStart->format('H:i');

                        $result[$dateKey][$timeKey][] = [
                            'user_id' => $slot->user_id,
                        ];
                    }

                    $currentStart->addMinutes($duration);
                }
            }

            $formatted = [];

            foreach ($result as $date => $times) {
                $formatted[$date] = collect($times)
                    ->filter(fn ($users) => count($users) > 0)
                    ->keys()
                    ->values()
                    ->all();
            }

            return [
                'status' => 200,
                'message' => 'Available slots fetched successfully.',
                'data' => $formatted,
            ];
        });

        return response()->json([
            'message' => $response['message'],
            'data' => $response['data'],
        ], $response['status']);
    }
}