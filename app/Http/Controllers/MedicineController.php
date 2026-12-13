<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;

class MedicineController extends Controller
{
    /**
     * Display a listing of medicines.
     */
    public function index(Request $request): View
    {
        $query = Medicine::query();

        // Search by name
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter by type
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        // Filter by stock status
        if ($request->has('low_stock')) {
            $query->where('stock_quantity', '<', 5);
        }

        // Filter by expiry
        if ($request->has('expired')) {
            $query->where('expiry_date', '<', now());
        }

        $key = 'medicines:index:' . Cache::get('data:version', 1) . ':' . md5(serialize($request->query()));
        $data = Cache::remember($key, 300, function () use ($query) {
            $medicines = $query->latest()->paginate(15);
            $lowStockMedicines = Medicine::where('stock_quantity', '<', 5)->get();
            $expiredMedicines = Medicine::where('expiry_date', '<', now())->get();

            return compact('medicines', 'lowStockMedicines', 'expiredMedicines');
        });

        return view('medicines.index', $data);
    }

    /**
     * Show the form for creating a new medicine.
     */
    public function create(): View
    {
        return view('medicines.create');
    }

    /**
     * Store a newly created medicine.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:tablet,syrup,injection,bottle,other',
            'stock_quantity' => 'required|integer|min:0',
            'ordered_date' => 'required|date',
            'expiry_date' => 'required|date|after:ordered_date',
            'supplier_name' => 'required|string|max:255'
        ]);

        Medicine::create($validated);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine added successfully.');
    }

    /**
     * Display the specified medicine.
     */
    public function show(Medicine $medicine): View
    {
        $medicine->load(['treatments' => function($query) {
            $query->latest()->with('visit.patient');
        }]);

        return view('medicines.show', compact('medicine'));
    }

    /**
     * Show the form for editing the specified medicine.
     */
    public function edit(Medicine $medicine): View
    {
        return view('medicines.edit', compact('medicine'));
    }

    /**
     * Update the specified medicine.
     */
    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:tablet,syrup,injection,bottle,other',
            'stock_quantity' => 'required|integer|min:0',
            'ordered_date' => 'required|date',
            'expiry_date' => 'required|date|after:ordered_date',
            'supplier_name' => 'required|string|max:255'
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.show', $medicine)
            ->with('success', 'Medicine updated successfully.');
    }

    /**
     * Update medicine stock.
     */
    public function updateStock(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'adjustment' => 'required|integer',
            'reason' => 'required|string'
        ]);

        $newStock = $medicine->stock_quantity + $validated['adjustment'];
        
        if ($newStock >= 0) {
            $medicine->update(['stock_quantity' => $newStock]);
            $message = 'Stock updated successfully.';
        } else {
            $message = 'Cannot reduce stock below 0.';
        }

        return back()->with('status', $message);
    }

    /**
     * Remove the specified medicine.
     */
    public function destroy(Medicine $medicine): RedirectResponse
    {
        if ($medicine->treatments()->exists()) {
            return back()->with('error', 'Cannot delete medicine that has been used in treatments.');
        }

        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deleted successfully.');
    }
}