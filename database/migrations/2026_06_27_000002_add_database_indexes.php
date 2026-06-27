<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * [table => [column => indexName]]
     */
    private function indexDefinitions(): array
    {
        return [
            'sales' => [
                'sale_date' => 'idx_sales_sale_date',
                'status' => 'idx_sales_status',
                'payment_method' => 'idx_sales_payment_method',
            ],
            'sale_items' => [
                'product_id' => 'idx_sale_items_product_id',
                'sale_id' => 'idx_sale_items_sale_id',
            ],
            'products' => [
                'barcode' => 'idx_products_barcode',
                'is_active' => 'idx_products_is_active',
            ],
            'purchase_orders' => [
                'order_date' => 'idx_po_order_date',
                'status' => 'idx_po_status',
                'payment_status' => 'idx_po_payment_status',
            ],
            'purchase_order_items' => [
                'product_id' => 'idx_po_items_product_id',
                'purchase_order_id' => 'idx_po_items_purchase_order_id',
            ],
            'stocks' => [
                'product_id' => 'idx_stocks_product_id',
                'warehouse_id' => 'idx_stocks_warehouse_id',
            ],
            'stock_movements' => [
                'product_id' => 'idx_stock_movements_product_id',
                'type' => 'idx_stock_movements_type',
                'created_at' => 'idx_stock_movements_created_at',
            ],
            'expenses' => [
                'expense_date' => 'idx_expenses_expense_date',
                'status' => 'idx_expenses_status',
                'expense_category_id' => 'idx_expenses_category_id',
            ],
            'activity_logs' => [
                'created_at' => 'idx_activity_logs_created_at',
                'model_type' => 'idx_activity_logs_model_type',
                'action' => 'idx_activity_logs_action',
            ],
            'members' => [
                'code' => 'idx_members_code',
                'membership_level' => 'idx_members_level',
                'is_active' => 'idx_members_is_active',
            ],
            'payments' => [
                'method' => 'idx_payments_method',
                'status' => 'idx_payments_status',
            ],
            'promotions' => [
                'start_date' => 'idx_promotions_start_date',
                'end_date' => 'idx_promotions_end_date',
                'is_active' => 'idx_promotions_is_active',
            ],
            'daily_closings' => [
                'closing_date' => 'idx_closings_closing_date',
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->indexDefinitions() as $table => $columns) {
            $existing = $this->getExistingIndexNames($table);

            Schema::table($table, function (Blueprint $tableBlueprint) use ($table, $columns, $existing) {
                foreach ($columns as $column => $indexName) {
                    if (in_array($indexName, $existing, true)) {
                        continue;
                    }
                    if (!Schema::hasColumn($table, $column)) {
                        continue;
                    }
                    $tableBlueprint->index($column, $indexName);
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->indexDefinitions() as $table => $columns) {
            Schema::table($table, function (Blueprint $tableBlueprint) use ($columns) {
                foreach ($columns as $column => $indexName) {
                    try {
                        $tableBlueprint->dropIndex($indexName);
                    } catch (\Exception $e) {
                        // Skip if index doesn't exist
                    }
                }
            });
        }
    }

    private function getExistingIndexNames(string $table): array
    {
        try {
            $indexes = Schema::getIndexes($table);
            return array_column($indexes, 'name');
        } catch (\Exception $e) {
            return [];
        }
    }
};
