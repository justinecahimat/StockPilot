<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Builder;

class IngredientController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Reusable Ingredient Filters
    |--------------------------------------------------------------------------
    */

    private function applyFilters(Request $request): Builder
    {
        $query = Ingredient::query();

        // Search by name, category, supplier, or unit
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by stock status
        if ($request->status === 'low_stock') {
            $query->whereColumn('quantity', '<=', 'min_quantity');
        }

        if ($request->status === 'in_stock') {
            $query->whereColumn('quantity', '>', 'min_quantity');
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Display Ingredients
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $ingredients = $this->applyFilters($request)
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = Ingredient::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        // Get active categories for the Add Ingredient dropdown
        $categoryOptions = Category::where('status', 'Active')
            ->orderBy('name')
            ->pluck('name');

        // Get active suppliers for the Add Ingredient dropdown
        $supplierOptions = Supplier::where('status', 'Active')
            ->orderBy('name')
            ->pluck('name');
        return view('ingredients', compact(
            'ingredients',
            'categories',
            'categoryOptions',
            'supplierOptions'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Store Ingredient
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:0',
            'min_quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'expiration_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        Ingredient::create($validated);

        return redirect()->back()->with(
            'success',
            'Ingredient added successfully!'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Show Ingredient Details
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $ingredient = Ingredient::findOrFail($id);

        return view('ingredients', [
            'ingredients' => Ingredient::whereKey($ingredient->id)->paginate(10),
            'categories' => Ingredient::whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'categoryOptions' => Category::where('status', 'Active')->orderBy('name')->pluck('name'),
            'supplierOptions' => Supplier::where('status', 'Active')->orderBy('name')->pluck('name'),
            'selectedIngredient' => $ingredient,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Export Ingredients as CSV
    |--------------------------------------------------------------------------
    */

    public function exportCsv(Request $request)
    {
        $ingredients = $this->applyFilters($request)
            ->orderBy('name', 'asc')
            ->get();

        return response()->streamDownload(function () use ($ingredients) {

            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Ingredient',
                'Category',
                'Quantity',
                'Unit',
                'Minimum Stock',
                'Supplier',
                'Status'
            ]);

            foreach ($ingredients as $item) {

                $status = $item->quantity <= $item->min_quantity
                    ? 'Low Stock'
                    : 'In Stock';

                fputcsv($file, [
                    $item->name,
                    $item->category ?? 'N/A',
                    $item->quantity,
                    $item->unit,
                    $item->min_quantity,
                    $item->supplier ?? 'N/A',
                    $status
                ]);
            }

            fclose($file);

        }, 'stockpilot-ingredients-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Export Ingredients as PDF Data
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $ingredients = $this->applyFilters($request)
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($ingredients);
    }
}
