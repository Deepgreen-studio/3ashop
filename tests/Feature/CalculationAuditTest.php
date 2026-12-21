<?php

namespace Tests\Feature;

use App\BusinessLocation;
use App\Contact;
use App\Product;
use App\TaxRate;
use App\Transaction;
use App\User;
use App\Utils\TransactionUtil;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * End-to-end audit of stock, pricing, profit and hand-cash calculations.
 * Runs against a cloned database (DB_DATABASE=3ashop_audit) inside a transaction.
 */
class CalculationAuditTest extends TestCase
{
    use DatabaseTransactions;

    private array $report = [];

    private function check(string $label, $expected, $actual): void
    {
        $ok = abs((float) $expected - (float) $actual) < 0.0001;
        $this->report[] = sprintf('%s %-55s expected=%-12s actual=%s', $ok ? 'PASS' : 'FAIL', $label, $expected, $actual);
    }

    private function qty(int $variation_id, int $location_id): float
    {
        return (float) DB::table('variation_location_details')
            ->where('variation_id', $variation_id)->where('location_id', $location_id)->value('qty_available');
    }

    private function handCash(?int $location_id = null): float
    {
        return (float) app(TransactionUtil::class)->inHandCash(null, null, $location_id);
    }

    private function date(): string
    {
        return now()->format('m/d/Y H:i');
    }

    private function createProduct(string $name, float $dpp, float $dpp_inc, float $dsp, float $dsp_inc, $tax_id, array $locations): Product
    {
        $res = $this->post('/products', [
            'name' => $name,
            'unit_id' => 1,
            'type' => 'single',
            'barcode_type' => 'C128',
            'enable_stock' => 1,
            'alert_quantity' => 0,
            'tax' => $tax_id,
            'tax_type' => 'exclusive',
            'sku' => '',
            'product_locations' => $locations,
            'single_dpp' => $dpp,
            'single_dpp_inc_tax' => $dpp_inc,
            'profit_percent' => round(($dsp - $dpp) / $dpp * 100, 2),
            'single_dsp' => $dsp,
            'single_dsp_inc_tax' => $dsp_inc,
            'submit_type' => 'submit',
        ]);
        $product = Product::where('name', $name)->latest('id')->first();
        $this->assertNotNull($product, "Product $name not created: ".$res->getStatusCode().' '.json_encode(session('status')));

        return $product->load('variations');
    }

    private function purchaseLine(Product $p, float $qty, float $price, float $tax_percent, $tax_id): array
    {
        $item_tax = round($price * $tax_percent / 100, 4);

        return [
            'product_id' => $p->id,
            'variation_id' => $p->variations->first()->id,
            'quantity' => $qty,
            'product_unit_id' => 1,
            'sub_unit_id' => 1,
            'pp_without_discount' => $price,
            'discount_percent' => 0,
            'purchase_price' => $price,
            'purchase_line_tax_id' => $tax_id,
            'item_tax' => $item_tax,
            'purchase_price_inc_tax' => $price + $item_tax,
            'profit_percent' => 0,
            'default_sell_price' => $p->variations->first()->default_sell_price,
        ];
    }

    private function createPurchase(int $supplier_id, array $lines, float $paid, int $location_id = 1, string $method = 'cash')
    {
        $total = 0;
        foreach ($lines as $l) {
            $total += $l['quantity'] * $l['purchase_price_inc_tax'];
        }
        $this->post('/purchases', [
            'contact_id' => $supplier_id,
            'ref_no' => '',
            'transaction_date' => $this->date(),
            'status' => 'received',
            'location_id' => $location_id,
            'exchange_rate' => 1,
            'purchases' => $lines,
            'discount_type' => '',
            'discount_amount' => 0,
            'tax_id' => '',
            'tax_amount' => 0,
            'shipping_charges' => 0,
            'total_before_tax' => $total,
            'final_total' => $total,
            'payment' => [['amount' => $paid, 'method' => $method, 'paid_on' => $this->date(), 'account_id' => '', 'note' => '']],
        ]);

        return Transaction::where('type', 'purchase')->latest('id')->first();
    }

    private function sellLine(Product $p, float $qty, float $unit_price, float $tax_percent, $tax_id, float $line_disc_pct = 0): array
    {
        $price_after_disc = $unit_price * (1 - $line_disc_pct / 100);
        $tax = round($price_after_disc * $tax_percent / 100, 4);

        return [
            'product_id' => $p->id,
            'variation_id' => $p->variations->first()->id,
            'quantity' => $qty,
            'unit_price' => $unit_price,
            'line_discount_type' => 'percentage',
            'line_discount_amount' => $line_disc_pct,
            'item_tax' => $tax,
            'tax_id' => $tax_id,
            'unit_price_inc_tax' => $price_after_disc + $tax,
            'enable_stock' => 1,
            'product_type' => 'single',
            'product_unit_id' => 1,
            'sub_unit_id' => 1,
            'base_unit_multiplier' => 1,
            'sell_line_note' => '',
        ];
    }

    private function createSale(int $contact_id, array $lines, float $discount, array $payments, string $change_return = '0', array $extra = [])
    {
        $total = 0;
        foreach ($lines as $l) {
            $total += $l['quantity'] * $l['unit_price_inc_tax'];
        }
        $payments['change_return'] = ['method' => 'cash', 'account_id' => ''];
        $res = $this->post('/pos', array_merge([
            'location_id' => 1,
            'contact_id' => $contact_id,
            'status' => 'final',
            'sub_type' => '',
            'price_group' => 0,
            'transaction_date' => $this->date(),
            'products' => $lines,
            'discount_type' => 'fixed',
            'discount_amount' => $discount,
            'tax_rate_id' => '',
            'tax_calculation_amount' => 0,
            'shipping_charges' => 0,
            'final_total' => $total - $discount,
            'change_return' => $change_return,
            'payment' => $payments,
            'is_credit_sale' => 0,
            'is_suspend' => 0,
            'sale_note' => '',
            'staff_note' => '',
        ], $extra));
        $json = json_decode($res->getContent(), true);
        if (($json['success'] ?? 0) != 1) {
            $this->report[] = 'FAIL POS store error: '.substr($res->getContent(), 0, 300);

            return null;
        }

        return Transaction::where('type', 'sell')->latest('id')->first();
    }

    protected function tearDown(): void
    {
        fwrite(STDERR, "\n".implode("\n", $this->report)."\n");
        parent::tearDown();
    }

    public function test_full_calculation_audit(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->get('/home');

        $business_id = 1;
        $tax = TaxRate::create(['business_id' => $business_id, 'name' => 'VAT 10', 'amount' => 10, 'created_by' => 1]);
        $supplier = Contact::create(['business_id' => $business_id, 'type' => 'supplier', 'name' => 'Audit Supplier', 'contact_id' => 'SUP-AUD', 'created_by' => 1, 'mobile' => '0100']);
        $customer = Contact::create(['business_id' => $business_id, 'type' => 'customer', 'name' => 'Audit Customer', 'contact_id' => 'CUS-AUD', 'created_by' => 1, 'mobile' => '0101']);
        $loc2 = BusinessLocation::find(1)->replicate();
        $loc2->name = 'Audit Branch';
        $loc2->location_id = 'BL-AUD';
        $loc2->save();

        // Products
        $rice = $this->createProduct('Audit Rice', 100, 100, 150, 150, null, [1, $loc2->id]);
        $oil = $this->createProduct('Audit Oil', 200, 220, 250, 275, $tax->id, [1, $loc2->id]);
        $vr = $rice->variations->first()->id;
        $vo = $oil->variations->first()->id;
        $this->check('Rice default sell price', 150, $rice->variations->first()->default_sell_price);
        $this->check('Oil sell price inc tax', 275, $oil->variations->first()->sell_price_inc_tax);

        // Opening stock: rice 10 @ 90
        $this->post('/opening-stock/save', [
            'product_id' => $rice->id,
            'stocks' => [1 => [$vr => [['quantity' => 10, 'purchase_price' => 90]]]],
        ]);
        $this->check('Rice qty after opening stock', 10, $this->qty($vr, 1));
        $os = Transaction::where('type', 'opening_stock')->where('opening_stock_product_id', $rice->id)->first();
        $this->check('Opening stock transaction total', 900, $os?->final_total);

        // Open register with 1000; hand cash checks are relative to the balance before the scenario
        $b = $this->handCash(1);
        $this->post('/cash-register', ['amount' => 1000, 'location_id' => 1]);
        $this->check('Hand cash after opening register 1000', $b + 1000, $this->handCash(1));

        // Purchase 1: rice 20 @100, oil 10 @200 + 10% -> 2000 + 2200 = 4200, fully paid cash
        $p1 = $this->createPurchase($supplier->id, [
            $this->purchaseLine($rice, 20, 100, 0, null),
            $this->purchaseLine($oil, 10, 200, 10, $tax->id),
        ], 4200);
        $this->check('Purchase 1 final_total', 4200, $p1->final_total);
        $this->check('Purchase 1 payment status paid', 1, $p1->payment_status == 'paid');
        $this->check('Rice qty after purchase 1', 30, $this->qty($vr, 1));
        $this->check('Oil qty after purchase 1', 10, $this->qty($vo, 1));
        $this->check('Hand cash after paying purchase 4200', $b + 1000 - 4200, $this->handCash(1));

        // Purchase 2: rice 10 @110, paid 500 -> partial
        $p2 = $this->createPurchase($supplier->id, [$this->purchaseLine($rice, 10, 110, 0, null)], 500);
        $this->check('Purchase 2 final_total', 1100, $p2->final_total);
        $this->check('Purchase 2 payment status partial', 1, $p2->payment_status == 'partial');
        $this->check('Rice qty after purchase 2', 40, $this->qty($vr, 1));
        $this->check('Hand cash after paying 500', $b + 1000 - 4700, $this->handCash(1));

        // Sale 1: rice 15 @150, oil 2 @250+10%=275 -> 2800, discount 100 -> 2700. Cash 3000, change 300
        $s1 = $this->createSale(1, [
            $this->sellLine($rice, 15, 150, 0, null),
            $this->sellLine($oil, 2, 250, 10, $tax->id),
        ], 100, [['amount' => '3,000.00', 'method' => 'cash', 'note' => '', 'account_id' => '']], '300.00');
        $this->check('Sale 1 final_total', 2700, $s1?->final_total);
        $this->check('Sale 1 total_before_tax (sum of lines)', 2800, $s1?->total_before_tax);
        $this->check('Sale 1 tax collected on oil (2 x 25)', 50, DB::table('transaction_sell_lines')->where('transaction_id', $s1?->id)->sum(DB::raw('quantity * item_tax')));
        $this->check('Sale 1 paid status', 1, $s1?->payment_status == 'paid');
        $paid_s1 = DB::table('transaction_payments')->where('transaction_id', $s1?->id)->sum(DB::raw('IF(is_return = 1, -amount, amount)'));
        $this->check('Sale 1 net payment (3000 - 300 change)', 2700, $paid_s1);
        $this->check('Rice qty after sale 1', 25, $this->qty($vr, 1));
        $this->check('Oil qty after sale 1', 8, $this->qty($vo, 1));
        $this->check('Hand cash after sale 1 (+2700)', $b + 1000 - 4700 + 2700, $this->handCash(1));

        $map = DB::table('transaction_sell_lines_purchase_lines as m')
            ->join('purchase_lines as pl', 'pl.id', '=', 'm.purchase_line_id')
            ->join('transaction_sell_lines as sl', 'sl.id', '=', 'm.sell_line_id')
            ->where('sl.transaction_id', $s1?->id)->where('sl.variation_id', $vr)
            ->sum(DB::raw('m.quantity * pl.purchase_price_inc_tax'));
        $this->check('Sale 1 rice COGS FIFO (10x90 + 5x100)', 1400, $map);

        // Sale 2: credit sale, rice 8 @150 with 10% line discount -> 8 x 135 = 1080 (POS pre-fills cash row with total)
        $s2 = $this->createSale($customer->id, [$this->sellLine($rice, 8, 150, 0, null, 10)], 0,
            [['amount' => '1,080.00', 'method' => 'cash', 'note' => '', 'account_id' => '']], '0', ['is_credit_sale' => 1]);
        $this->check('Sale 2 final_total', 1080, $s2?->final_total);
        $this->check('Sale 2 payment status due', 1, $s2?->payment_status == 'due');
        $this->check('Rice qty after sale 2', 17, $this->qty($vr, 1));
        $this->check('Hand cash unchanged by credit sale', $b + 1000 - 4700 + 2700, $this->handCash(1));

        // Sale 3: change above 1000 (formatted "1,200.00"): oil 1 @275, pay 1475 -> change 1200
        $s3 = $this->createSale(1, [$this->sellLine($oil, 1, 250, 10, $tax->id)], 0,
            [['amount' => '1,475.00', 'method' => 'cash', 'note' => '', 'account_id' => '']], '1,200.00');
        $this->check('Sale 3 final_total', 275, $s3?->final_total);
        $this->check('Hand cash after sale 3 (+275)', $b + 1000 - 4700 + 2700 + 275, $this->handCash(1));
        $this->check('Oil qty after sale 3', 7, $this->qty($vo, 1));

        // Sale 4: suspended sale -> no stock movement, no cash
        $this->createSale(1, [$this->sellLine($oil, 1, 250, 10, $tax->id)], 0,
            [['amount' => '275.00', 'method' => 'cash', 'note' => '', 'account_id' => '']], '0', ['is_suspend' => 1, 'status' => 'draft']);
        $this->check('Oil qty unchanged by suspended sale', 7, $this->qty($vo, 1));
        $this->check('Hand cash unchanged by suspended sale', $b + 1000 - 4700 + 2700 + 275, $this->handCash(1));

        // Sell return: 3 rice from sale 1
        $s1_rice_line = DB::table('transaction_sell_lines')->where('transaction_id', $s1?->id)->where('variation_id', $vr)->first();
        $this->post('/sell-return', [
            'transaction_id' => $s1?->id,
            'transaction_date' => $this->date(),
            'invoice_no' => '',
            'discount_type' => '',
            'discount_amount' => 0,
            'tax_id' => '',
            'tax_amount' => 0,
            'tax_percent' => 0,
            'products' => [['sell_line_id' => $s1_rice_line?->id, 'quantity' => 3, 'unit_price_inc_tax' => 150]],
        ]);
        $ret = Transaction::where('type', 'sell_return')->where('return_parent_id', $s1?->id)->first();
        $this->check('Sell return final_total (3 x 150)', 450, $ret?->final_total);
        $this->check('Rice qty after sell return', 20, $this->qty($vr, 1));
        $qr = DB::table('transaction_sell_lines_purchase_lines')->where('sell_line_id', $s1_rice_line?->id)->sum('qty_returned');
        $this->check('Sell return mapped qty_returned', 3, $qr);

        // Purchase return: 2 oil from purchase 1 (220 inc tax each)
        $p1_oil = DB::table('purchase_lines')->where('transaction_id', $p1->id)->where('variation_id', $vo)->first();
        $this->post('/purchase-return', ['transaction_id' => $p1->id, 'ref_no' => '', 'returns' => [$p1_oil->id => 2], 'tax_amount' => 0]);
        $pr = Transaction::where('type', 'purchase_return')->where('return_parent_id', $p1->id)->first();
        $this->check('Purchase return final_total (2 x 220)', 440, $pr?->final_total);
        $this->check('Oil qty after purchase return', 5, $this->qty($vo, 1));

        // Stock adjustment: 12 rice written off @100 (UI posts the raw total)
        $this->post('/stock-adjustments', [
            'location_id' => 1, 'ref_no' => '', 'transaction_date' => $this->date(), 'adjustment_type' => 'abnormal',
            'final_total' => '1200', 'total_amount_recovered' => 0, 'additional_notes' => '',
            'products' => [['product_id' => $rice->id, 'variation_id' => $vr, 'quantity' => 12, 'unit_price' => 100, 'enable_stock' => 1]],
        ]);
        $adj = Transaction::where('type', 'stock_adjustment')->latest('id')->first();
        $this->check('Stock adjustment final_total (12 x 100)', 1200, $adj?->final_total);
        $this->check('Rice qty after adjustment of 12', 8, $this->qty($vr, 1));

        // Stock transfer: 3 rice from location 1 to branch
        $this->post('/stock-transfers', [
            'location_id' => 1, 'transfer_location_id' => $loc2->id, 'ref_no' => '', 'transaction_date' => $this->date(),
            'status' => 'completed', 'shipping_charges' => 0, 'final_total' => '300', 'additional_notes' => '',
            'products' => [['product_id' => $rice->id, 'variation_id' => $vr, 'quantity' => 3, 'unit_price' => 100, 'enable_stock' => 1, 'product_unit_id' => 1, 'sub_unit_id' => 1, 'base_unit_multiplier' => 1]],
        ]);
        $this->check('Rice qty at main after transfer', 5, $this->qty($vr, 1));
        $this->check('Rice qty at branch after transfer', 3, $this->qty($vr, $loc2->id));

        // Expense 300 cash, then expense refund 50 cash
        $expense = fn ($amount, $refund) => $this->post('/expenses', [
            'location_id' => 1, 'ref_no' => '', 'transaction_date' => $this->date(), 'final_total' => $amount,
            'expense_for' => '', 'contact_id' => '', 'additional_notes' => 'audit', 'is_refund' => $refund,
            'payment' => [['amount' => $amount, 'method' => 'cash', 'paid_on' => $this->date(), 'account_id' => '', 'note' => '']],
        ]);
        $expense(300, 0);
        $cash = $b + 1000 - 4700 + 2700 + 275 - 300;
        $this->check('Hand cash after expense 300', $cash, $this->handCash(1));
        $expense(50, 1);
        $cash += 50;
        $this->check('Hand cash after expense refund 50', $cash, $this->handCash(1));

        // Cash ledger maintenance: edit and delete an earlier entry, later balances must follow
        $util = app(TransactionUtil::class);
        $purchase_entry = \App\Payment::where('transaction_id', $p2->id)->where('type', 'purchase')->first();
        $util->transactionPayment(contact_id: $supplier->id, transaction_id: $p2->id, type: 'purchase', payment_type: 'debit', amount: 800, update: $purchase_entry->id, location_id: 1);
        $cash -= 300;
        $this->check('Hand cash after editing purchase payment 500 -> 800', $cash, $this->handCash(1));
        $last = \App\Payment::where('location_id', 1)->where('staff_name', 1)->latest('id')->first();
        $this->check('Latest ledger row carries edited balance', $cash, $last->hand_cash);
        $util->deleteHandCashEntry($purchase_entry->fresh());
        $cash += 800;
        $this->check('Hand cash after deleting purchase payment 800', $cash, $this->handCash(1));
        $this->check('Latest ledger row after delete', $cash, \App\Payment::where('location_id', 1)->where('staff_name', 1)->latest('id')->value('hand_cash'));

        // Large amounts (above 999,999.99) must be stored
        $util->transactionPayment(contact_id: null, transaction_id: null, type: 'deposit', payment_type: 'credit', amount: '2,500,000.00', location_id: 1);
        $cash += 2500000;
        $this->check('Hand cash after 25 lakh deposit', $cash, $this->handCash(1));

        // Second cashier at the same location: location total includes both cash books
        $cashier = User::where('business_id', 1)->where('id', '!=', 1)->first()
            ?? User::create(['business_id' => 1, 'surname' => '', 'first_name' => 'Audit', 'last_name' => 'Cashier', 'username' => 'audit_cashier', 'email' => 'audit@example.com', 'password' => bcrypt('x'), 'language' => 'en']);
        if ($cashier) {
            $this->actingAs($cashier);
            $util->transactionPayment(contact_id: null, transaction_id: null, type: 'deposit', payment_type: 'credit', amount: 700, location_id: 1);
            $this->actingAs($user);
            $cash += 700;
            $this->check('Hand cash includes second staff cash book', $cash, $this->handCash(1));
        }

        // Stock value & profit
        $this->check('Closing stock value (rice 5x110 + branch 3x100 + oil 5x220)', 550 + 300 + 1100,
            $util->getOpeningClosingStock($business_id, now()->format('Y-m-d'), null));
        $pl = $util->getProfitLossDetails($business_id, null, now()->startOfYear()->format('Y-m-d'), now()->format('Y-m-d'));
        $this->check('P&L opening stock (opening lot 10 x 90)', 900, $pl['opening_stock']);
        $this->check('P&L closing stock', 1950, $pl['closing_stock']);
        // s1 rice: 7x(150-90) + 5x(150-100) = 670, s1 oil 2x55 = 110, s2 8x(135-100) = 280, s3 oil 55
        $this->check('P&L gross profit', 670 + 110 + 280 + 55, $pl['gross_profit']);
        $this->check('P&L total adjustment', 1200, $pl['total_adjustment']);
        $this->check('P&L total expense (300 - 50 refund)', 250, $pl['total_expense']);
        $this->check('P&L net profit', 1115 - 100 - 250 - 1200, $pl['net_profit']);

        $stock = DB::table('variation_location_details')->whereIn('variation_id', [$vr, $vo])->sum('qty_available');
        $lots = DB::table('purchase_lines as pl')->join('transactions as t', 't.id', '=', 'pl.transaction_id')
            ->whereIn('pl.variation_id', [$vr, $vo])
            ->sum(DB::raw('pl.quantity - pl.quantity_sold - pl.quantity_returned - pl.quantity_adjusted'));
        $this->check('Stock on hand equals sum of unconsumed purchase lots', $stock, $lots);

        // Dashboard totals
        $t = $this->getJson('/home/get-totals?start='.now()->startOfYear()->format('Y-m-d').'&end='.now()->format('Y-m-d').'&location_id=', ['X-Requested-With' => 'XMLHttpRequest'])->json();
        $this->check('Dashboard total sell (2700 + 1080 + 275)', 4055, $t['total_sell'] ?? null);
        $this->check('Dashboard invoice due (credit sale)', 1080, $t['invoice_due'] ?? null);
        $this->check('Dashboard total purchase (4200 + 1100)', 5300, $t['total_purchase'] ?? null);
        $this->check('Dashboard purchase due (1100 - 500)', 600, $t['purchase_due'] ?? null);
        $this->check('Dashboard sell return', 450, $t['total_sell_return'] ?? null);
        $this->check('Dashboard purchase return', 440, $t['total_purchase_return'] ?? null);
        $this->check('Dashboard expense (300 - 50 refund)', 250, $t['total_expense'] ?? null);
        $this->check('Dashboard net (sell - due - expense)', 4055 - 1080 - 250, $t['net'] ?? null);

        $failures = array_filter($this->report, fn ($l) => str_starts_with($l, 'FAIL'));
        $this->assertEmpty($failures, count($failures).' calculation checks failed');
    }
}
