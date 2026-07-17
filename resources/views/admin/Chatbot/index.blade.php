@extends('admin.layout.app')

@section('title', 'Asisten Chatbot Admin')

@section('konten')
<div class="container-fluid p-0" style="max-width: 800px;">
    <div class="card shadow border-0 rounded-3 overflow-hidden bg-white">
        <div class="card-header bg-dark text-white p-3 d-flex align-items-center">
            <div class="bg-info text-white rounded-circle p-2 d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px;">
                <i class="fas fa-robot fa-lg"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0">LogiBot - Asisten Gudang</h5>
                <small class="text-info font-monospace" style="font-size: 11px;"><i class="fas fa-circle text-success me-1"></i> Online & Siap Membantu</small>
            </div>
        </div>

        <div class="card-body p-4 bg-light" id="chatWindow" style="height: 400px; overflow-y: auto; display: flex; flex-direction: column;">
            <div class="d-flex mb-3">
                <div class="bg-white text-dark rounded-3 p-3 shadow-sm border" style="max-width: 75%;">
                    <span class="d-block small text-muted fw-bold mb-1"><i class="fas fa-robot me-1"></i> LogiBot</span>
                    Halo Admin! Saya adalah asisten virtual sistem ini. Anda bisa tanyakan kepada saya mengenai: 
                    <ul class="mb-0 mt-1 ps-3 small text-secondary">
                        <li><strong>"stok"</strong> (untuk cek jumlah total barang & stok menipis)</li>
                        <li><strong>"pengadaan"</strong> (untuk info ajuan pengadaan yang belum di-ACC)</li>
                        <li><strong>"peminjaman"</strong> (untuk pantauan aset yang dibawa petugas)</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card-footer bg-white p-3 border-top">
            <form id="chatForm" class="input-group">
                @csrf
                <input type="text" id="userMessage" class="form-control rounded-start-pill border-secondary px-3" placeholder="Ketik pertanyaan Anda di sini..." required autocomplete="off">
                <button type="submit" id="btnKirim" class="btn btn-primary rounded-end-pill px-4 fw-bold">
                    <i class="fas fa-paper-plane me-2"></i>Kirim
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chatForm');
        
        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const messageInput = document.getElementById('userMessage');
                const chatWindow = document.getElementById('chatWindow');
                const btnKirim = document.getElementById('btnKirim');
                const userText = messageInput.value.trim();
                
                if (userText === '') return;

                // Tampilkan pesan Admin di layar sebelah kanan
                const userHtml = `
                    <div class="d-flex mb-3 justify-content-end">
                        <div class="bg-primary text-white rounded-3 p-3 shadow-sm text-end" style="max-width: 75%;">
                            <span class="d-block small text-white-50 fw-bold mb-1">Anda <i class="fas fa-user-cog ms-1"></i></span>
                            ` + userText + `
                        </div>
                    </div>
                `;
                chatWindow.insertAdjacentHTML('beforeend', userHtml);
                messageInput.value = ''; 
                chatWindow.scrollTop = chatWindow.scrollHeight;

                // Kunci tombol kirim dan tampilkan indikator mengetik sementara
                btnKirim.disabled = true;
                const typingId = 'typing-' + Date.now();
                const typingHtml = `
                    <div class="d-flex mb-3" id="` + typingId + `">
                        <div class="bg-white text-muted rounded-3 p-3 shadow-sm border small">
                            <i class="fas fa-spinner fa-spin me-2"></i>LogiBot sedang berpikir...
                        </div>
                    </div>
                `;
                chatWindow.insertAdjacentHTML('beforeend', typingHtml);
                chatWindow.scrollTop = chatWindow.scrollHeight;

                // Kirim data ke Controller lewat AJAX Fetch
               // GANTI BARIS FETCH LAMA DENGAN VERSI AMAN INI:
                // MENGGUNAKAN URL ABSOLUT LARAVEL AGAR SESUAI DENGAN STRUKTUR URL /PUBLIC/ KAMU
                fetch("{{ url('/admin/chatbot/tanyakan') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ pesan: userText })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("HTTP Status Terdeteksi: " + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    const typingEl = document.getElementById(typingId);
                    if (typingEl) typingEl.remove();
                    btnKirim.disabled = false;

                    // Tampilkan jawaban Bot di layar sebelah kiri
                    const botHtml = `
                        <div class="d-flex mb-3">
                            <div class="bg-white text-dark rounded-3 p-3 shadow-sm border" style="max-width: 75%;">
                                <span class="d-block small text-muted fw-bold mb-1"><i class="fas fa-robot me-1"></i> LogiBot</span>
                                ` + data.jawaban + `
                            </div>
                        </div>
                    `;
                    chatWindow.insertAdjacentHTML('beforeend', botHtml);
                    chatWindow.scrollTop = chatWindow.scrollHeight;
                })
                .catch(error => {
                    const typingEl = document.getElementById(typingId);
                    if (typingEl) typingEl.remove();
                    btnKirim.disabled = false;
                    console.error("Detail Error:", error);

                    // Menampilkan pesan eror dengan penggabungan string yang aman dari interferensi Blade Laravel
                    const errorHtml = `
                        <div class="d-flex mb-3">
                            <div class="bg-light text-danger rounded-3 p-3 shadow-sm border small" style="max-width: 75%;">
                                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Sistem Macet:</strong> ` + error.message + `
                            </div>
                        </div>
                    `;
                    chatWindow.insertAdjacentHTML('beforeend', errorHtml);
                    chatWindow.scrollTop = chatWindow.scrollHeight;
                });
            });
        }
    });
</script>
@endsection