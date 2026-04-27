<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorSlotRequest;
use App\Models\DoctorSlot;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DoctorSlotController extends Controller
{
    public function store(StoreDoctorSlotRequest $request)
    {
        $doctor = $request->user();

        DB::transaction(function () use ($request, $doctor) {
            DoctorSlot::query()
                ->where('user_id', $doctor->id)
                ->whereBetween('slot_date', [$request->start_date, $request->end_date])
                ->delete();

            if (empty($request->slots)) {
                return;
            }

            $dates = CarbonPeriod::create($request->start_date, $request->end_date);
            $insertData = [];

            foreach ($dates as $date) {
                foreach ($request->slots as $slot) {
                    $insertData[] = [
                        'user_id' => $doctor->id,
                        'slot_date' => $date->format('Y-m-d'),
                        'start_time' => $slot['start_time'],
                        'end_time' => $slot['end_time'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            DoctorSlot::insert($insertData);
        });

        $slots = DoctorSlot::query()
            ->where('user_id', $doctor->id)
            ->whereBetween('slot_date', [$request->start_date, $request->end_date])
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        Cache::flush();
        return response()->json([
            'message' => 'Doctor slots updated successfully.',
            'data' => $slots,
        ]);
    }

    public function index(Request $request)
    {
        $doctor = $request->user();

        $query = DoctorSlot::query()
            ->where('user_id', $doctor->id);

        if ($request->filled('start_date')) {
            $query->whereDate('slot_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('slot_date', '<=', $request->end_date);
        }

        $allowedSorts = ['slot_date', 'start_time', 'end_time'];
        $sortBy = in_array($request->get('sort_by'), $allowedSorts) ? $request->get('sort_by') : 'slot_date';
        $sortDirection = $request->get('sort_direction') === 'desc' ? 'desc' : 'asc';

        $slots = $query
            ->orderBy($sortBy, $sortDirection)
            ->orderBy('start_time')
            ->paginate($request->get('per_page', 10));

        return response()->json($slots);
    }
}