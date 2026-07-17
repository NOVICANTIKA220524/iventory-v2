<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http; // WAJIB DIPANGGIL UNTUK TEMBAK API GEMINI

class ChatbotController extends Controller
{
    public function index()
    {
        return view('admin.chatbot.index');
    }

    public function tanyakan(Request $request)
    {
        $request->validate([
            'pesan' => 'required|string',
        ]);

        $pesanUser = $request->input('pesan');

        // 1. INISIALISASI VARIABEL DATA GUDANG
        $totalBarang  = 0;
        $pending      = 0;
        $dipinjam     = 0;
        $petugas      = 0;
        
        // Variabel baru untuk menampung teks SELURUH daftar nama barang dan stoknya
        $teksSemuaBarang = "Belum ada data barang di database.";

        try {
            if (\Schema::hasTable('tb_barang')) {
                $totalBarang = DB::table('tb_barang')->count();
                
                // KUNCI PERUBAHAN: Mengambil SEMUA data barang dari database secara global tanpa filter stok < 5
                $semuaBarang = DB::table('tb_barang')->get();
                
                if ($semuaBarang->isNotEmpty()) {
                    $listBarang = [];
                    foreach ($semuaBarang as $b) {
                        $listBarang[] = "- {$b->nama_brg} (Stok saat ini: {$b->stok} pcs)";
                    }
                    // Gabungkan array menjadi teks panjang dengan baris baru
                    $teksSemuaBarang = implode("\n", $listBarang);
                }
            }
            if (\Schema::hasTable('tb_ajuan')) {
                $pending     = DB::table('tb_ajuan')->where('val', 0)->count();
            }
            if (\Schema::hasTable('tb_peminjaman')) {
                $dipinjam    = DB::table('tb_peminjaman')->where('status', 'Dipinjam')->count();
            }
            if (\Schema::hasTable('tb_petugas')) {
                $petugas     = DB::table('tb_petugas')->count();
            }
        } catch (\Exception $dbError) {
            \Log::error('Chatbot DB Warning: ' . $dbError->getMessage());
        }

        // 2. EMBED / SUNTIKKAN DATA LENGKAP KE SYSTEM INSTRUCTION GEMINI
        $systemInstruction = "Anda adalah Asisten AI Logistik Gudang yang cerdas dan ramah. "
            . "Tugas Anda adalah menjawab pertanyaan Admin berdasarkan data rill gudang berikut:\n"
            . "- Total jenis barang saat ini: {$totalBarang} jenis.\n\n"
            . "DAFTAR SELURUH BARANG DAN STOKNYA DI GUDANG:\n"
            . "{$teksSemuaBarang}\n\n" // Sekarang AI tahu semua barang beserta stoknya!
            . "- Ajuan pengadaan petugas yang butuh ACC (Pending): {$pending} ajuan.\n"
            . "- Transaksi peminjaman aset aktif (belum dikembalikan): {$dipinjam} transaksi.\n"
            . "- Total petugas aktif: {$petugas} orang.\n\n"
            . "Jawablah pertanyaan user dengan santun, profesional, dan gunakan data spesifik di atas untuk menginformasikan stok barang, baik yang banyak maupun yang menipis. "
            . "Jangan menjawab tidak tahu jika nama barangnya ada di dalam daftar di atas.";

        // 3. AMBIL API KEY
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'jawaban' => 'Eror Sistem: API Key Gemini belum dikonfigurasi di file .env Anda.'
            ], 500);
        }

        try {
            // 4. TEMBAK API GOOGLE GEMINI 2.5 FLASH
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->withoutVerifying()
            ->post("https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent?key=" . $apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemInstruction . "\n\nPertanyaan User: " . $pesanUser]
                        ]
                    ]
                ]
            ]);

            $hasilJson = $response->json();
            
            if (isset($hasilJson['error'])) {
                return response()->json([
                    'jawaban' => 'Eror dari Google Gemini: ' . $hasilJson['error']['message']
                ]);
            }

            $jawabanAi = $hasilJson['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$jawabanAi) {
                return response()->json([
                    'jawaban' => 'Sistem menerima respon kosong dari API.'
                ]);
            }
            
            $jawabanAiClean = str_replace(['**', '*'], ['<strong>', '</strong>'], $jawabanAi);

            return response()->json(['jawaban' => $jawabanAiClean]);

        } catch (\Exception $e) {
            return response()->json([
                'jawaban' => 'Terjadi kesalahan koneksi PHP ke server AI Google: ' . $e->getMessage()
            ], 500);
        }
    }
}