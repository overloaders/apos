<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\Stock;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\DailyClosing;
use App\Models\Supplier;
use App\Models\Member;
use App\Models\Shift;
use App\Models\CashRegister;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;

class BusinessProcessTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $admin;
    private User $cashier;
    private Product $product;
    private Category $category;
    private Unit $unit;
    private Warehouse $warehouse;
    private Supplier $supplier;
    private Member $member;
    private ExpenseCategory $expenseCategory;
    private CashRegister $cashRegister;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        $adminRole = Role::factory()->create([
            'name' => 'Administrator',
            'slug' => 'admin',
            'permissions' => ['*'],
        ]);

        $cashierRole = Role::factory()->create([
            'name' => 'Kasir',
            'slug' => 'kasir',
            'permissions' => ['pos.access', 'sales.view'],
        ]);

        // Create admin user
        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        $this->cashier = User::factory()->create([
            'role_id' => $cashierRole->id,
            'is_active' => true,
        ]);

        // Create master data
        $this->category = Category::factory()->create(['name' => 'Makanan', 'slug' => 'makanan']);
        $this->unit = Unit::factory()->create(['name' => 'Pcs', 'symbol' => 'pcs']);
        $this->warehouse = Warehouse::factory()->create(['name' => 'Gudang Utama', 'code' => 'WH-001', 'is_main' => true]);
        $this->supplier = Supplier::factory()->create(['name' => 'Supplier A', 'code' => 'SUP-001']);
        $this->member = Member::factory()->create(['name' => 'Member Test', 'code' => 'MBR-001', 'membership_level' => 'gold']);
        $this->expenseCategory = ExpenseCategory::factory()->create(['name' => 'Operasional']);
        $this->cashRegister = CashRegister::factory()->create([
            'name' => 'Kasir 1',
            'warehouse_id' => $this->warehouse->id,
        ]);

        // Create product
        $this->product = Product::factory()->create([
            'name' => 'Produk Test',
            'barcode' => '8999909001001',
            'category_id' => $this->category->id,
            'unit_id' => $this->unit->id,
            'cost_price' => 5000,
            'selling_price' => 10000,
            'min_stock' => 5,
            'is_active' => true,
        ]);

        // Create stock
        Stock::factory()->create([
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 50,
        ]);
    }

    /** @test */
    public function test_activity_logger_handles_null_model()
    {
        $logger = app(ActivityLogger::class);
        
        // Should not throw an exception when model is null
        $log = $logger->log('test_action', null, 'Test description');
        
        $this->assertNotNull($log);
        $this->assertEquals('test_action', $log->action);
        $this->assertNull($log->model_type);
        $this->assertNull($log->model_id);
    }

    /** @test */
    public function test_pos_can_process_sale_and_update_stock()
    {
        $this->actingAs($this->admin);

        // Open a shift first
        $shift = Shift::factory()->create([
            'user_id' => $this->admin->id,
            'cash_register_id' => $this->cashRegister->id,
            'status' => 'open',
            'opened_at' => Carbon::now(),
        ]);

        $response = $this->postJson(route('pos.cashier.processSale'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 3,
                    'price' => $this->product->selling_price,
                ],
            ],
            'payment_method' => 'cash',
            'amount_paid' => 50000,
            'shift_id' => $shift->id,
        ]);

        $response->assertJson(['success' => true]);

        // Check stock decreased
        $stock = Stock::where('product_id', $this->product->id)
            ->where('warehouse_id', $this->warehouse->id)
            ->first();
        $this->assertEquals(47, $stock->quantity);

        // Check sale record exists
        $this->assertDatabaseHas('sales', [
            'user_id' => $this->admin->id,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function test_expense_approval_workflow()
    {
        $this->actingAs($this->admin);

        // Create pending expense
        $expense = Expense::factory()->create([
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 100000,
            'status' => 'pending',
            'user_id' => $this->cashier->id,
            'expense_date' => Carbon::today(),
        ]);

        $this->assertTrue($expense->isPending());

        // Approve expense
        $response = $this->post(route('finance.expenses.approve', $expense));
        $response->assertSessionHas('success');

        $expense->refresh();
        $this->assertTrue($expense->isApproved());
        $this->assertNotNull($expense->approved_by);
        $this->assertNotNull($expense->approved_at);
    }

    /** @test */
    public function test_daily_closing_prevents_future_dates()
    {
        $this->actingAs($this->admin);

        $futureDate = Carbon::tomorrow()->addDay()->format('Y-m-d');

        $response = $this->post(route('finance.closings.close'), [
            'closing_date' => $futureDate,
        ]);

        $response->assertSessionHasErrors('closing_date');
    }

    /** @test */
    public function test_daily_closing_calculates_profit_correctly()
    {
        $this->actingAs($this->admin);

        // Create a sale with cash_register_id
        $sale = Sale::factory()->create([
            'user_id' => $this->admin->id,
            'total' => 30000,
            'subtotal' => 30000,
            'status' => 'completed',
            'sale_date' => Carbon::today(),
            'payment_method' => 'cash',
            'cash_register_id' => $this->cashRegister->id,
        ]);

        SaleItem::factory()->create([
            'sale_id' => $sale->id,
            'product_id' => $this->product->id,
            'quantity' => 3,
            'unit_price' => 10000,
            'subtotal' => 30000,
        ]);

        // Create an approved expense
        Expense::factory()->create([
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 5000,
            'status' => 'approved',
            'user_id' => $this->admin->id,
            'expense_date' => Carbon::today(),
        ]);

        // Do daily closing
        $response = $this->post(route('finance.closings.close'), [
            'closing_date' => Carbon::today()->format('Y-m-d'),
        ]);

        $response->assertSessionHas('success');

        // Verify closing record
        $closing = DailyClosing::whereDate('closing_date', Carbon::today()->format('Y-m-d'))->first();
        $this->assertNotNull($closing);
        $this->assertEquals(30000, (float) $closing->total_sales);
        $this->assertEquals(5000, (float) $closing->total_expenses);
        $this->assertEquals(15000, (float) $closing->total_cogs); // 3 * 5000
        $this->assertEquals(15000, (float) $closing->gross_profit); // 30000 - 15000
        $this->assertEquals(10000, (float) $closing->net_profit); // 15000 - 5000
    }

    /** @test */
    public function test_is_date_closed_static_method()
    {
        // No closing yet
        $this->assertFalse(DailyClosing::isDateClosed(Carbon::today()->format('Y-m-d')));

        // Create a closing
        DailyClosing::factory()->create([
            'closing_date' => Carbon::today(),
            'status' => 'closed',
        ]);

        $this->assertTrue(DailyClosing::isDateClosed(Carbon::today()->format('Y-m-d')));
    }

    /** @test */
    public function test_cannot_approve_expense_on_closed_date()
    {
        $this->actingAs($this->admin);

        // Close today
        DailyClosing::factory()->create([
            'closing_date' => Carbon::today(),
            'status' => 'closed',
        ]);

        // Try to approve expense on closed date
        $expense = Expense::factory()->create([
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 50000,
            'status' => 'pending',
            'user_id' => $this->cashier->id,
            'expense_date' => Carbon::today(),
        ]);

        $response = $this->post(route('finance.expenses.approve', $expense));
        $response->assertSessionHas('error');
    }

    /** @test */
    public function test_role_permission_validation()
    {
        // Test admin has all permissions
        $this->assertTrue($this->admin->hasPermission('*'));
        $this->assertTrue($this->admin->hasPermission('pos.access'));
        $this->assertTrue($this->admin->hasPermission('settings.manage'));

        // Test cashier has limited permissions
        $this->assertTrue($this->cashier->hasPermission('pos.access'));
        $this->assertFalse($this->cashier->hasPermission('settings.manage'));
        $this->assertFalse($this->cashier->hasPermission('expenses.manage'));
    }

    /** @test */
    public function test_product_low_stock_scope()
    {
        // Product has 50 stock and min_stock 5 - should NOT be in lowStock scope
        $lowStockProducts = Product::lowStock()->get();
        $this->assertFalse($lowStockProducts->contains('id', $this->product->id));

        // Reduce stock to below minimum
        Stock::where('product_id', $this->product->id)
            ->update(['quantity' => 3]);

        // Now it should be in lowStock scope
        $lowStockProducts = Product::lowStock()->get();
        $this->assertTrue($lowStockProducts->contains('id', $this->product->id));
    }

    /** @test */
    public function test_stock_movement_is_tracked()
    {
        $this->actingAs($this->admin);

        // Open a shift first
        $shift = Shift::factory()->create([
            'user_id' => $this->admin->id,
            'cash_register_id' => $this->cashRegister->id,
            'status' => 'open',
            'opened_at' => Carbon::now(),
        ]);

        // Process sale which should create stock movement
        $this->postJson(route('pos.cashier.processSale'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 5,
                    'price' => $this->product->selling_price,
                ],
            ],
            'payment_method' => 'cash',
            'amount_paid' => 100000,
            'shift_id' => $shift->id,
        ]);

        // Check stock was reduced
        $stock = Stock::where('product_id', $this->product->id)->first();
        $this->assertEquals(45, $stock->quantity);
    }
}
