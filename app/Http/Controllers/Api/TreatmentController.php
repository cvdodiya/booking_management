<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTreatmentRequest;
use App\Http\Requests\UpdateTreatmentRequest;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Services\CurrencyConversionService;

class TreatmentController extends Controller
{
    public function index(Request $request, CurrencyConversionService $currencyService)
    {
        $query = Treatment::query()->with('doctors:id,name,email');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $allowedSorts = ['duration', 'price'];
        $sortBy = in_array($request->get('sort_by'), $allowedSorts) ? $request->get('sort_by') : 'id';
        $sortDirection = $request->get('sort_direction') === 'desc' ? 'desc' : 'asc';
        $currency = strtoupper($request->get('currency', 'USD'));

        $treatments = $query
            ->orderBy($sortBy, $sortDirection)
            ->paginate($request->get('per_page', 10));

        try {
            $treatments->getCollection()->transform(function ($treatment) use ($currency, $currencyService) {
                $treatment->price_usd = (float) $treatment->price;
                $treatment->converted_price = $currencyService->convert((float) $treatment->price, $currency);
                $treatment->currency = $currency;

                return $treatment;
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'message' => 'Treatments fetched successfully.',
            'currency' => $currency,
            'data' => $treatments,
        ]);
    }

    public function store(StoreTreatmentRequest $request)
    {
        $treatment = Treatment::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'price' => $request->price,
        ]);

        $treatment->doctors()->sync($request->user_ids);
        $treatment->load('doctors:id,name,email');
        Cache::flush();

        return response()->json([
            'message' => 'Treatment created successfully.',
            'treatment' => $treatment,
        ], 201);
    }

    public function update(UpdateTreatmentRequest $request, Treatment $treatment)
    {
        $treatment->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'price' => $request->price,
        ]);

        $treatment->doctors()->sync($request->user_ids);
        $treatment->load('doctors:id,name,email');
        Cache::flush();

        return response()->json([
            'message' => 'Treatment updated successfully.',
            'treatment' => $treatment,
        ]);
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        Cache::flush();
        
        return response()->json([
            'message' => 'Treatment deleted successfully.',
        ]);
    }
}