<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function index()
    {
        return view('petugas.chatbot.index');
    }

    public function sendMessage(Request $request)
    {
        $pesanUser = strtolower(trim($request->message));
        $jawaban = "";

        // LOGIKA UTAMA: MEMBACA KATA KUNCI PESAN
        if (Str::contains($pesanUser, ['halo', 'hi', 'p', 'pagi', 'siang', 'malam'])) {
            $jawaban = "Halo! Saya adalah Asisten Gudang Pintar. Ada yang bisa saya bantu terkait informasi logistik, stok barang, atau peminjaman hari ini?";
        
        } elseif (Str::contains($pesanUser, ['stok', 'daftar barang', 'sisa barang'])) {
            // Ambil semua barang dari database
            $tb_barang = DB::table('tb_barang')->get();
            
            if ($tb_barang->isEmpty()) {
                $jawaban = "Saat ini tidak ada data barang yang terdaftar di sistem gudang.";
            } else {
                $jawaban = "Berikut adalah daftar sisa stok barang saat ini:<br><ul class='mb-0'>";
                foreach ($tb_barang as $b) {
                    $jawaban .= "<li><strong>{$b->nama_brg}</strong> (Kode: {$b->kode_brg}) &rarr; Sisa Stok: <strong>{$b->stok}</strong></li>";
                }
                $jawaban .= "</ul>";
            }

        } elseif (Str::contains($pesanUser, ['pinjam', 'peminjaman'])) {
            // Ambil data barang yang statusnya sedang dipinjam
            $dipinjam = DB::table('peminjamans')->where('val', 'Dipinjam')->get();
            
            if ($dipinjam->isEmpty()) {
                $jawaban = "Kabar baik! Saat ini tidak ada barang/aset kantor yang sedang dipinjam. Semua aset ready di gudang.";
            } else {
                $jawaban = "Berikut adalah daftar aset kantor yang statusnya **Sedang Dipinjam**:<br><ul class='mb-0'>";
                foreach ($dipinjam as $p) {
                    $jawaban .= "<li><strong>{$p->nama_brg}</strong> ({$p->jml_pinjam} unit) &rarr; Dipinjam oleh: <em>{$p->peminjam}</em></li>";
                }
                $jawaban .= "</ul>";
            }

        } elseif (Str::contains($pesanUser, ['habis', 'kosong'])) {
            // Cek barang yang stoknya 0
            $habis = DB::table('tb_barang')->where('stok', '<=', 0)->get();
            
            if ($habis->isEmpty()) {
                $jawaban = "Aman! Tidak ada stok barang yang kosong di gudang saat ini.";
            } else {
                $jawaban = "Peringatan! Barang-barang berikut stoknya telah **Habis (0)**:<br><ul class='text-danger mb-0'>";
                foreach ($habis as $h) {
                    $habisList[] = "<li>{$h->nama_brg} (Kode: {$h->kode_brg})</li>";
                }
                $jawaban .= implode('', $habisList) . "</ul> Segera lakukan ajuan pengadaan barang ke Admin.";
            }

        } else {
            // Jawaban default jika bot bingung
            $jawaban = "Maaf, saya belum memahami maksud Anda. <br><br>Coba ketik kata kunci seperti:<br>" .
                       "- <strong>'stok'</strong> untuk melihat semua sisa barang.<br>" .
                       "- <strong>'pinjam'</strong> untuk melihat aset yang sedang dibawa luar.<br>" .
                       "- <strong>'habis'</strong> untuk mengecek barang yang kosong.";
        }

        return response()->json([
            'val' => 'success',
            'reply' => $jawaban
        ]);
    }
}