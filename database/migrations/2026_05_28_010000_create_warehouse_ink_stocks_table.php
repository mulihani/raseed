<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('warehouse_ink_stocks');

        Schema::create('warehouse_ink_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ink_item_id')->constrained()->restrictOnDelete();
            $table->integer('quantity')->default(0);
            $table->timestamps();

            $table->unique(['warehouse_id', 'ink_item_id']);
            $table->index('quantity');
        });

        $supplies = DB::table('stock_supply_items')
            ->join('stock_supplies', 'stock_supply_items.stock_supply_id', '=', 'stock_supplies.id')
            ->select('stock_supplies.warehouse_id', 'stock_supply_items.ink_item_id', DB::raw('sum(stock_supply_items.quantity) as quantity'))
            ->groupBy('stock_supplies.warehouse_id', 'stock_supply_items.ink_item_id');

        $issues = DB::table('stock_issue_items')
            ->join('stock_issues', 'stock_issue_items.stock_issue_id', '=', 'stock_issues.id')
            ->select('stock_issues.warehouse_id', 'stock_issue_items.ink_item_id', DB::raw('sum(stock_issue_items.quantity) as quantity'))
            ->groupBy('stock_issues.warehouse_id', 'stock_issue_items.ink_item_id');

        $now = now();

        $supplies->get()->each(function ($row) use ($now) {
            DB::table('warehouse_ink_stocks')->updateOrInsert(
                ['warehouse_id' => $row->warehouse_id, 'ink_item_id' => $row->ink_item_id],
                ['quantity' => (int) $row->quantity, 'created_at' => $now, 'updated_at' => $now]
            );
        });

        $issues->get()->each(function ($row) use ($now) {
            $stock = DB::table('warehouse_ink_stocks')
                ->where('warehouse_id', $row->warehouse_id)
                ->where('ink_item_id', $row->ink_item_id)
                ->first();

            DB::table('warehouse_ink_stocks')->updateOrInsert(
                ['warehouse_id' => $row->warehouse_id, 'ink_item_id' => $row->ink_item_id],
                [
                    'quantity' => (int) ($stock?->quantity ?? 0) - (int) $row->quantity,
                    'created_at' => $stock?->created_at ?? $now,
                    'updated_at' => $now,
                ]
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_ink_stocks');
    }
};
