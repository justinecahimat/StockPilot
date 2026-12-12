<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockOut;
use App\Models\Ingredient;
use App\Models\InventoryActivity;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    public function create()
    {
        $ingredients = Ingredient::all();
        return view('stock_out', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ingredient' => 'required|string|exists:ingredients,name',
            'quantity' => 'required|numeric|min:0.01',
            'unit_cost' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
            'issued_to' => 'nullable|string|max:255',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $insufficientStock = DB::transaction(function () use ($request) {
            $ingredient = Ingredient::where('name', $request->ingredient)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ingredient->quantity < $request->quantity) {
                return $ingredient->quantity;
            }

            StockOut::create([
                'ingredient' => $ingredient->name,
                'quantity' => $request->quantity,
                'unit_cost' => $request->unit_cost,
                'reason' => $request->reason,
                'issued_to' => $request->issued_to,
                'date' => $request->date,
                'notes' => $request->notes,
            ]);

            $ingredient->quantity -= $request->quantity;
            $ingredient->save();

            InventoryActivity::create([
                'ingredient_id' => $ingredient->id,
                'transaction_type' => 'Stock-Out',
                'quantity' => $request->quantity,
                'user_id' => $request->user()->id,
            ]);

            return null;
        });

        if ($insufficientStock !== null) {
            return back()
                ->withErrors([
                    'quantity' => 'Issued quantity exceeds available stock (' . $insufficientStock . ').',
                ])
                ->withInput();
        }

        return redirect()->route('ingredients.index')->with('success', 'Stock-Out recorded successfully and inventory updated!');
    }
}