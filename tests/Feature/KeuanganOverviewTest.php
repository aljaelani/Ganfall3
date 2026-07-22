use App\Models\Booking;
use App\Models\DokuWithdrawal;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it correctly calculates kas nyata and doku balance', function () {
    // 1. Create a customer
    $user = User::factory()->create(['role' => 'customer']);

    // 2. Create bookings
    // Cash booking (paid)
    Booking::factory()->create([
        'user_id' => $user->id,
        'payment_status' => 'paid',
        'payment_method' => 'cash',
        'total_price' => 50000,
        'booking_date' => now(),
    ]);

    // QRIS booking (paid)
    Booking::factory()->create([
        'user_id' => $user->id,
        'payment_status' => 'paid',
        'payment_method' => 'qris',
        'total_price' => 75000,
        'booking_date' => now(),
    ]);

    // Online/Doku booking (paid)
    Booking::factory()->create([
        'user_id' => $user->id,
        'payment_status' => 'paid',
        'payment_method' => 'midtrans', // Online
        'total_price' => 100000,
        'booking_date' => now(),
    ]);

    // 3. Create expense
    Expense::create([
        'name' => 'Beli Pomade',
        'amount' => 30000,
        'expense_date' => now(),
        'category' => 'operasional',
        'payment_method' => 'cash',
    ]);

    // 4. Create withdrawals
    // Success withdrawal of 40000
    DokuWithdrawal::create([
        'amount' => 40000,
        'fee' => 0,
        'withdrawal_date' => now(),
        'status' => 'success',
    ]);

    // Pending withdrawal of 20000
    DokuWithdrawal::create([
        'amount' => 20000,
        'fee' => 0,
        'withdrawal_date' => now(),
        'status' => 'pending',
    ]);

    // Kas Nyata should be:
    // Cash Booking (50000) + QRIS Booking (75000) + Success WD (40000) - Expense (30000) = 135000
    $omsetOfflineReal = Booking::where('payment_status', 'paid')
        ->whereIn('payment_method', ['cash', 'qris'])
        ->sum('total_price');
    $wdSuccessReal = DokuWithdrawal::where('status', 'success')->sum('amount');
    $totalPengeluaranReal = Expense::sum('amount');
    $kasNyataReal = $omsetOfflineReal + $wdSuccessReal - $totalPengeluaranReal;

    expect($kasNyataReal)->toBe(135000.0);

    // Saldo Doku (Belum Cair) should be:
    // Online Booking (100000) - WD Success (40000) - WD Pending (20000) = 40000
    $omsetDokuReal = Booking::where('payment_status', 'paid')
        ->whereNotIn('payment_method', ['cash', 'qris'])
        ->sum('total_price');
    $wdAllReal = DokuWithdrawal::whereIn('status', ['pending', 'success'])->sum('amount');
    $saldoDokuReal = $omsetDokuReal - $wdAllReal;

    expect($saldoDokuReal)->toBe(40000.0);

    // Pencairan Doku (Dalam Proses) should be:
    // WD Pending (20000) = 20000
    $wdPendingReal = DokuWithdrawal::where('status', 'pending')->sum('amount');

    expect($wdPendingReal)->toBe(20000.0);
});
