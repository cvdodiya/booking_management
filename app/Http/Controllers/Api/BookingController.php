<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\DoctorSlot;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\BookingListRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BookingController extends Controller
{
    public function index(BookingListRequest $request): JsonResponse
    {
        $user = $request->user();

        $query = Booking::query()->with(['treatment', 'user']);

        if ($user->role === 'doctor') {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('treatment_id')) {
            $query->where('treatment_id', $request->treatment_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date_time', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('start_date_time', '<=', $request->end_date);
        }

        if ($request->has('is_cancelled')) {
            $query->where('is_cancelled', $request->boolean('is_cancelled'));
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                ->orWhere('patient_email', 'like', "%{$search}%")
                ->orWhere('patient_phone_number', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'start_date_time');
        $sortDirection = $request->get('sort_direction', 'asc');

        $bookings = $query
            ->orderBy($sortBy, $sortDirection)
            ->paginate($request->get('per_page', 10));

        if ($bookings->isEmpty()) {
            return response()->json([
                'message' => 'No records found.',
                'data' => [],
            ]);
        }

        return response()->json([
            'message' => 'Bookings fetched successfully.',
            'data' => $bookings,
        ]);
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {
            $treatment = Treatment::with('users')->findOrFail($request->treatment_id);

            $requestedStart = Carbon::parse($request->start_date_time);
            $requestedEnd = $requestedStart->copy()->addMinutes($treatment->duration);
            $bookingDate = $requestedStart->toDateString();
            
            $userIds = $treatment->users()->pluck('users.id');

            if ($request->filled('doctor_id')) {
                $doctorId = (int) $request->doctor_id;

                if (! $userIds->contains($doctorId)) {
                    return response()->json([
                        'message' => 'Selected doctor is not assigned to this treatment.',
                    ], 422);
                }

                $userIds = collect([$doctorId]);
            }

            $selectedDoctorId = null;

            foreach ($userIds as $userId) {
                $hasSlot = DoctorSlot::query()
                    ->where('user_id', $userId)
                    ->whereDate('slot_date', $bookingDate)
                    ->whereTime('start_time', '<=', $requestedStart->format('H:i:s'))
                    ->whereTime('end_time', '>=', $requestedEnd->format('H:i:s'))
                    ->exists();

                if (! $hasSlot) {
                    continue;
                }

                $hasConflict = Booking::query()
                    ->where('user_id', $userId)
                    ->where('is_cancelled', false)
                    ->where(function ($query) use ($requestedStart, $requestedEnd) {
                        $query->where('start_date_time', '<', $requestedEnd)
                            ->where('end_date_time', '>', $requestedStart);
                    })
                    ->exists();

                if (! $hasConflict) {
                    $selectedDoctorId = $userId;
                    break;
                }
            }

            if (! $selectedDoctorId) {
                return response()->json([
                    'message' => 'Selected slot is no longer available.',
                ], 422);
            }

            $booking = Booking::create([
                'user_id' => $selectedDoctorId,
                'treatment_id' => $treatment->id,
                'treatment_title' => $treatment->title,
                'treatment_duration' => $treatment->duration,
                'treatment_price' => $treatment->price,
                'patient_name' => $request->patient_name,
                'patient_email' => $request->patient_email,
                'patient_phone_number' => $request->patient_phone_number,
                'start_date_time' => $requestedStart,
                'end_date_time' => $requestedEnd,
                'is_cancelled' => false,
                'cancelled_at' => null,
            ]);

            Cache::flush();

            return response()->json([
                'message' => 'Booking created successfully.',
                'data' => $booking,
            ], 201);
        });
    }

    public function cancel(Booking $booking, Request $request): JsonResponse
    {
        $doctor = $request->user();

        if ($booking->user_id !== $doctor->id) {
            return response()->json([
                'message' => 'No record found.',
            ], 404);
        }

        if ($booking->is_cancelled) {
            return response()->json([
                'message' => 'Booking is already cancelled.',
            ], 422);
        }

        $booking->update([
            'is_cancelled' => true,
            'cancelled_at' => now(),
        ]);

        Cache::flush();

        return response()->json([
            'message' => 'Booking cancelled successfully.',
            'data' => $booking->fresh(),
        ]);
    }
}