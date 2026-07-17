@extends('petugas.layout.app')

@section('title', 'Asisten Chatbot AI')

@section('konten')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-dark text-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold"><i class="fas fa-comments text-info me-2"></i> Gudang Virtual Assistant</h6>
                    <span class="badge bg-success rounded-pill px-2.5 py-1.5"><i class="fas fa-circle me-1 small"></i> Online</span>
                </div>
                
                <div class="card-body bg-light" id="chatBox" style="height: 420px; overflow-y: auto; padding: 20px;">
                    
                    <div class="d-flex mb-3 align-items-start">
                        <div class="bg-primary text-white p-3 rounded-3 shadow-sm max-width-75" style="border-top-left-radius: 0 !important; max-width: 80%;">
                            <p class="mb-0 small fw-bold text-warning"><i class="fas fa-robot me-1"></i> Asisten Logistik</p>
                            <p class="mb-0" style="font-size: 14px;">Halo! Selamat datang di pusat bantuan instan gudang. Ketik <strong>"stok"</strong> untuk memantau sisa barang, atau ketik <strong>"pinjam"</strong> untuk melihat aset eksternal.</p>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white border-top p-3">
                    <form id="chatForm" class="d-flex">
                        @csrf
                        <input type="text" id="userInput" class="form-control me-2 py-2 px-3 border-2 rounded-pill shadow-none" placeholder="Ketik pertanyaan Anda di sini... (contoh: Cek stok)" autocomplete="off" required>
                        <button type="submit" class="btn btn-info text-white fw-bold px-4 rounded-pill shadow-sm" id="btnSend">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('chatForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const inputEl = document.getElementById('userInput');
        const chatBox = document.getElementById('chatBox');
        const btnSend = document.getElementById('btnSend');
        const userText = inputEl.value.trim();
        
        if (!userText) return;

        // 1. Tampilkan pesan user ke dalam chatbox
        const userMessageHtml = `
            <div class="d-flex mb-3 justify-content-end">
                <div class="bg-white border text-dark p-3 rounded-3 shadow-sm" style="border-top-right-radius: 0 !important; max-width: 80%;">
                    <p class="mb-0 small fw-bold text-secondary text-end"><i class="fas fa-user me-1"></i> Anda</p>
                    <p class="mb-0" style="font-size: 14px;">${userText}</p>
                </div>
            </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', userMessageHtml);
        chatBox.scrollTop = chatBox.scrollHeight; // Scroll otomatis ke bawah
        
        // Bersihkan inputan & matikan tombol kirim sementara
        inputEl.value = '';
        btnSend.disabled = true;

        // Tampilkan indikator mengetik singkat
        const typingId = 'typing-' + Date.now();
        const typingHtml = `
            <div class="d-flex mb-3 align-items-start" id="${typingId}">
                <div class="bg-primary text-white p-3 rounded-3 shadow-sm" style="border-top-left-radius: 0 !important;">
                    <p class="mb-0 small text-white-50"><i class="fas fa-spinner fa-spin me-1"></i> Mengetik...</p>
                </div>
            </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', typingHtml);
        chatBox.scrollTop = chatBox.scrollHeight;

        // 2. Kirim data via AJAX POST ke Controller Laravel
        fetch("{{ route('petugas.chatbot.send') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRAL-TOKEN": "{{ csrf_token() }}",
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({ message: userText })
        })
        .then(response => response.json())
        .then(data => {
            // Hapus indikator mengetik
            document.getElementById(typingId).remove();
            
            // Tampilkan balasan real dari bot
            const botMessageHtml = `
                <div class="d-flex mb-3 align-items-start">
                    <div class="bg-primary text-white p-3 rounded-3 shadow-sm" style="border-top-left-radius: 0 !important; max-width: 80%;">
                        <p class="mb-0 small fw-bold text-warning"><i class="fas fa-robot me-1"></i> Asisten Logistik</p>
                        <p class="mb-0" style="font-size: 14px;">${data.reply}</p>
                    </div>
                </div>
            `;
            chatBox.insertAdjacentHTML('beforeend', botMessageHtml);
            chatBox.scrollTop = chatBox.scrollHeight;
            btnSend.disabled = false;
        })
        .catch(error => {
            document.getElementById(typingId).remove();
            console.error("Error:", error);
            btnSend.disabled = false;
        });
    });
</script>
@endsection