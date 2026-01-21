# 📝 Contoh Code & Implementasi Lanjutan

## 1️⃣ Contoh Request Validation

### Validate Penyewaan
```php
// app/Http/Requests/StorePenyewaanRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePenyewaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'sepeda_id' => 'required|exists:sepedas,id',
            'tanggal_penyewaan' => [
                'required',
                'date',
                'after_or_equal:today',
                function ($attribute, $value, $fail) {
                    // Sepeda tidak boleh disewa jika ada penyewaan aktif
                    $sepeda = \App\Models\Sepeda::find($this->sepeda_id);
                    if ($sepeda->status === 'disewa') {
                        $fail('Sepeda sedang disewa.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'sepeda_id.required' => 'Pilih sepeda terlebih dahulu',
            'sepeda_id.exists' => 'Sepeda tidak ditemukan',
            'tanggal_penyewaan.required' => 'Tanggal penyewaan harus diisi',
            'tanggal_penyewaan.after_or_equal' => 'Tanggal harus hari ini atau setelah hari ini',
        ];
    }
}
```

---

## 2️⃣ Custom Scope Queries

### Advanced Scope Queries
```php
// app/Models/Penyewaan.php

class Penyewaan extends Model
{
    // Scope: Penyewaan dalam bulan tertentu
    public function scopeBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal_penyewaan', $bulan)
                     ->whereYear('tanggal_penyewaan', $tahun);
    }

    // Scope: Penyewaan dengan total bayar minimum
    public function scopeMinimalBayar($query, $nominal)
    {
        return $query->where('total_bayar', '>=', $nominal);
    }

    // Scope: Penyewaan expired (belum dikembalikan tapi sudah melebihi durasi)
    public function scopeExpired($query, $hariTambahan = 1)
    {
        return $query->where('status', 'sedang_disewa')
                     ->whereDate('tanggal_penyewaan', '<=', now()->subDays($hariTambahan));
    }

    // Scope: Join dengan user dan sepeda
    public function scopeWithRelations($query)
    {
        return $query->with('user', 'sepeda.jenisSepeda');
    }
}

// Penggunaan:
$penyewaanDesember = Penyewaan::bulan(12, 2025)->get();
$penyewaanBesar = Penyewaan::minimalBayar(100000)->get();
$penyewaanExpired = Penyewaan::expired(3)->get(); // > 3 hari
```

---

## 3️⃣ Repository Pattern

### PenyewaanRepository
```php
// app/Repositories/PenyewaanRepository.php

namespace App\Repositories;

use App\Models\Penyewaan;
use App\Models\Sepeda;

class PenyewaanRepository
{
    /**
     * Get total pendapatan dalam range tanggal
     */
    public function getTotalPendapatan($dari, $sampai): float
    {
        return Penyewaan::sudahDikembalikan()
            ->whereBetween('tanggal_pengembalian', [$dari, $sampai])
            ->sum('total_bayar');
    }

    /**
     * Get statistik penyewaan harian
     */
    public function getStatistikHarian($tanggal): array
    {
        return Penyewaan::whereDate('tanggal_penyewaan', $tanggal)
            ->select(\DB::raw('COUNT(*) as total_penyewaan'))
            ->select(\DB::raw('SUM(total_bayar) as total_pendapatan'))
            ->first()
            ->toArray();
    }

    /**
     * Get sepeda paling sering disewa
     */
    public function getSepedaPopuler($limit = 5)
    {
        return Sepeda::withCount(['penyewaans' => function ($query) {
            $query->where('status', 'sudah_dikembalikan');
        }])
        ->orderByDesc('penyewaans_count')
        ->limit($limit)
        ->get();
    }

    /**
     * Validate sewa sepeda
     */
    public function validateSewaSeped($sepedaId, $tanggal): array
    {
        $sepeda = Sepeda::find($sepedaId);
        
        if (!$sepeda) {
            return ['success' => false, 'message' => 'Sepeda tidak ditemukan'];
        }

        if ($sepeda->status !== 'tersedia') {
            return ['success' => false, 'message' => 'Sepeda tidak tersedia'];
        }

        return [
            'success' => true, 
            'sepeda' => $sepeda,
            'harga' => $sepeda->jenisSepeda->harga_per_hari
        ];
    }
}

// Penggunaan di Controller:
class PenyewaanController extends Controller
{
    public function __construct(private PenyewaanRepository $repository) {}

    public function store(Request $request)
    {
        $validated = $this->repository->validateSewaSeped(
            $request->sepeda_id,
            $request->tanggal_penyewaan
        );

        if (!$validated['success']) {
            return back()->with('error', $validated['message']);
        }

        // ... proses penyewaan
    }
}
```

---

## 4️⃣ Service Layer

### PenyewaanService
```php
// app/Services/PenyewaanService.php

namespace App\Services;

use App\Models\Penyewaan;
use App\Models\Sepeda;
use Illuminate\Support\Carbon;

class PenyewaanService
{
    /**
     * Create penyewaan
     */
    public function createPenyewaan($userId, $sepedaId, $tanggalPenyewaan): Penyewaan
    {
        $sepeda = Sepeda::findOrFail($sepedaId);

        $penyewaan = Penyewaan::create([
            'user_id' => $userId,
            'sepeda_id' => $sepedaId,
            'tanggal_penyewaan' => $tanggalPenyewaan,
            'harga_per_hari' => $sepeda->jenisSepeda->harga_per_hari,
            'status' => 'sedang_disewa',
        ]);

        $sepeda->update(['status' => 'disewa']);

        return $penyewaan;
    }

    /**
     * Return sepeda dan hitung bayar
     */
    public function returnSepeda(Penyewaan $penyewaan, $tanggalPengembalian): array
    {
        if ($penyewaan->status !== 'sedang_disewa') {
            throw new \Exception('Penyewaan sudah dikembalikan');
        }

        $tanggalPengembalian = Carbon::parse($tanggalPengembalian);
        $jumlahHari = $tanggalPengembalian->diffInDays($penyewaan->tanggal_penyewaan);
        $jumlahHari = max($jumlahHari, 1); // Minimal 1 hari

        $totalBayar = $penyewaan->harga_per_hari * $jumlahHari;

        $penyewaan->update([
            'tanggal_pengembalian' => $tanggalPengembalian,
            'jumlah_hari' => $jumlahHari,
            'total_bayar' => $totalBayar,
            'status' => 'sudah_dikembalikan',
        ]);

        $penyewaan->sepeda->update(['status' => 'tersedia']);

        return [
            'penyewaan' => $penyewaan,
            'jumlah_hari' => $jumlahHari,
            'total_bayar' => $totalBayar,
            'denda' => 0, // Bisa tambah denda jika terlambat
        ];
    }

    /**
     * Hitung estimasi bayar
     */
    public function hitungEstimasiBayar($hargaPerHari, $tanggalMulai, $tanggalSelesai): array
    {
        $mulai = Carbon::parse($tanggalMulai);
        $selesai = Carbon::parse($tanggalSelesai);
        
        $jumlahHari = $selesai->diffInDays($mulai);
        $jumlahHari = max($jumlahHari, 1);
        
        $total = $hargaPerHari * $jumlahHari;

        return [
            'jumlah_hari' => $jumlahHari,
            'harga_per_hari' => $hargaPerHari,
            'total' => $total,
        ];
    }

    /**
     * Get laporan penjualan
     */
    public function getLaporanPenjualan($dari, $sampai): array
    {
        $penyewaans = Penyewaan::sudahDikembalikan()
            ->whereBetween('tanggal_pengembalian', [$dari, $sampai])
            ->with('user', 'sepeda.jenisSepeda')
            ->get();

        return [
            'total_transaksi' => $penyewaans->count(),
            'total_pendapatan' => $penyewaans->sum('total_bayar'),
            'rata_rata_transaksi' => $penyewaans->avg('total_bayar'),
            'pendapatan_terbesar' => $penyewaans->max('total_bayar'),
            'detail' => $penyewaans,
        ];
    }
}

// Penggunaan di Controller:
class PenyewaanController extends Controller
{
    public function __construct(private PenyewaanService $service) {}

    public function store(Request $request)
    {
        try {
            $penyewaan = $this->service->createPenyewaan(
                auth()->id(),
                $request->sepeda_id,
                $request->tanggal_penyewaan
            );

            return redirect()->route('penyewaan.index')
                           ->with('success', 'Penyewaan berhasil dibuat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updatePengembalian(Request $request, Penyewaan $penyewaan)
    {
        try {
            $hasil = $this->service->returnSepeda(
                $penyewaan,
                $request->tanggal_pengembalian
            );

            return redirect()->route('penyewaan.index')
                           ->with('success', 'Sepeda dikembalikan. Total: Rp ' . 
                                  number_format($hasil['total_bayar'], 0, ',', '.'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
```

---

## 5️⃣ Event & Listener

### Event Penyewaan Dibuat
```php
// app/Events/PenyewaanCreated.php

namespace App\Events;

use App\Models\Penyewaan;
use Illuminate\Broadcasting\Channel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PenyewaanCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public Penyewaan $penyewaan) {}

    public function broadcastOn(): array
    {
        return [new Channel('channel-name')];
    }
}

// app/Listeners/SendPenyewaanNotification.php

namespace App\Listeners;

use App\Events\PenyewaanCreated;

class SendPenyewaanNotification
{
    public function handle(PenyewaanCreated $event): void
    {
        // Log atau kirim notifikasi
        \Log::info('Penyewaan dibuat: ' . $event->penyewaan->id);
    }
}

// Trigger di Controller:
PenyewaanCreated::dispatch($penyewaan);
```

---

## 6️⃣ API Endpoints (Bonus)

### Create API Route
```php
// routes/api.php

Route::middleware('auth:sanctum')->group(function () {
    // API: Get penyewaan
    Route::get('/penyewaan', function () {
        return \App\Models\Penyewaan::with('user', 'sepeda.jenisSepeda')->get();
    });

    // API: Get statistik
    Route::get('/statistik', function () {
        return [
            'total_sepeda' => \App\Models\Sepeda::count(),
            'tersedia' => \App\Models\Sepeda::tersedia()->count(),
            'disewa' => \App\Models\Sepeda::disewa()->count(),
            'total_pendapatan' => \App\Models\Penyewaan::sudahDikembalikan()
                ->sum('total_bayar'),
        ];
    });
});
```

---

## 7️⃣ Export to Excel (Bonus)

### Install Maatwebsite/Excel
```bash
composer require maatwebsite/excel
```

### Create Export Class
```php
// app/Exports/PenyewaanExport.php

namespace App\Exports;

use App\Models\Penyewaan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PenyewaanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Penyewaan::with('user', 'sepeda')
            ->select('id', 'user_id', 'sepeda_id', 'tanggal_penyewaan',
                    'tanggal_pengembalian', 'total_bayar', 'status')
            ->get();
    }

    public function headings(): array
    {
        return ['ID', 'User', 'Sepeda', 'Tanggal Sewa', 'Tanggal Kembali', 'Total', 'Status'];
    }
}

// Gunakan di Controller:
Route::get('/export-penyewaan', function () {
    return \Maatwebsite\Excel\Facades\Excel::download(
        new PenyewaanExport, 
        'penyewaan.xlsx'
    );
});
```

---

## 8️⃣ Denda & Keterlambatan

### Add Denda Model
```php
// app/Models/Denda.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $fillable = ['penyewaan_id', 'nominal', 'alasan'];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class);
    }
}

// Migration
Schema::create('dendas', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penyewaan_id')->constrained();
    $table->decimal('nominal', 10, 2);
    $table->text('alasan');
    $table->timestamps();
});

// Calculate late fee
public function calculateDenda($hariTerlambat, $tarifPerHari = 10000)
{
    return $hariTerlambat * $tarifPerHari;
}
```

---

## 9️⃣ Testing

### Feature Test
```php
// tests/Feature/PenyewaanTest.php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Sepeda;
use App\Models\JenisSepeda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenyewaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->jenisSepeda = JenisSepeda::factory()->create();
        $this->sepeda = Sepeda::factory()->create([
            'jenis_sepeda_id' => $this->jenisSepeda->id
        ]);
        $this->user = User::factory()->create();
    }

    public function test_can_create_penyewaan()
    {
        $response = $this->actingAs($this->user)
            ->post('/penyewaan', [
                'sepeda_id' => $this->sepeda->id,
                'tanggal_penyewaan' => now()->addDay(),
            ]);

        $this->assertDatabaseHas('penyewaans', [
            'sepeda_id' => $this->sepeda->id,
            'status' => 'sedang_disewa',
        ]);
    }

    public function test_sepeda_status_becomes_disewa()
    {
        $this->actingAs($this->user)
            ->post('/penyewaan', [
                'sepeda_id' => $this->sepeda->id,
                'tanggal_penyewaan' => now()->addDay(),
            ]);

        $this->assertEquals('disewa', $this->sepeda->fresh()->status);
    }
}

// Run test
php artisan test
```

---

## 🔟 Artisan Commands Custom

### Create Laporan Harian
```php
// app/Console/Commands/LaporanPenyewaanHarian.php

namespace App\Console\Commands;

use App\Models\Penyewaan;
use Illuminate\Console\Command;

class LaporanPenyewaanHarian extends Command
{
    protected $signature = 'laporan:harian';
    protected $description = 'Generate laporan penyewaan harian';

    public function handle()
    {
        $hari = now()->toDateString();
        
        $laporan = Penyewaan::whereDate('tanggal_penyewaan', $hari)
            ->orWhereDate('tanggal_pengembalian', $hari)
            ->with('user', 'sepeda.jenisSepeda')
            ->get();

        $totalPendapatan = $laporan
            ->where('status', 'sudah_dikembalikan')
            ->sum('total_bayar');

        $this->info("=== LAPORAN PENYEWAAN $hari ===");
        $this->info("Total Transaksi: " . $laporan->count());
        $this->info("Total Pendapatan: Rp " . number_format($totalPendapatan));
        
        $laporan->each(function ($item) {
            $this->line($item->user->name . " - " . $item->sepeda->nomor_seri);
        });
    }
}

// Run: php artisan laporan:harian
```

---

## 📌 Best Practices

1. **Always Validate Input**: Gunakan Form Requests
2. **Use Transactions**: Untuk operasi multi-table
3. **Implement Logging**: Track user activities
4. **Cache Results**: Untuk query yang sering
5. **Use Queues**: Untuk sending notifications
6. **Write Tests**: Unit & Feature tests
7. **Use Migrations**: Jangan alter table manual
8. **Comment Your Code**: Self-documenting code

---

Semua contoh di atas siap digunakan dan dapat dikustomisasi sesuai kebutuhan project Anda! 🚀
