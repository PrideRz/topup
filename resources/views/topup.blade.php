@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-900">
    <div class="bg-gray-800 rounded-xl shadow-lg p-8 w-full max-w-md">
        <h2 class="text-gray-300 text-sm font-semibold mb-2 tracking-wide">DATA PESANAN</h2>
        <label class="block text-gray-400 text-xs mb-1" for="game_id">Masukkan ID Game</label>

        <form id="topup-form" action="{{ route('transaction.store') }}" method="POST">
            @csrf
            <input id="game_id" name="game_id" type="text" placeholder="Contoh: 123456789" class="w-full mb-4 px-4 py-2 rounded-lg bg-gray-700 text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            <input type="hidden" name="nominal_id" id="nominal_id" />
            <input type="hidden" name="payment_method_id" id="payment_method_id" />

        <label class="block text-gray-400 text-xs mb-2">Pilih Nominal Top Up</label>
        <div class="grid grid-cols-3 gap-3 mb-6">
            @foreach($nominals as $nominal)
                <button data-id="{{ $nominal->id }}" class="nominal-item bg-gray-700 hover:bg-blue-700 text-gray-200 rounded-lg py-3 flex flex-col items-center relative">
                    <span class="font-bold">{{ $nominal->label }}</span>
                    <span class="text-xs">Rp {{ number_format($nominal->price, 0, ',', '.') }}</span>
                    @if($nominal->badge)
                        <span class="absolute top-1 right-2 bg-blue-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $nominal->badge }}</span>
                    @endif
                </button>
            @endforeach
        </div>

        <label class="block text-gray-400 text-xs mb-2">Metode Pembayaran</label>
        <div class="grid grid-cols-2 gap-3 mb-6">
            @foreach($methods as $method)
                @php
                    $isActive = $method->status === 'active';
                @endphp
                <button data-id="{{ $method->id }}" class="payment-item border-2 {{ $isActive ? 'border-blue-500 text-blue-400' : 'border-gray-600 text-gray-500' }} bg-gray-700 rounded-lg py-3 flex flex-col items-center" {{ $isActive ? '' : 'disabled' }}>
                    <span class="font-bold">{{ $method->name }}</span>
                    <span class="text-xs">{{ $isActive ? 'Aktif' : 'Coming Soon' }}</span>
                </button>
            @endforeach
        </div>

            <button id="submit-btn" type="submit" disabled class="w-full bg-blue-700 text-gray-200 py-3 rounded-lg font-semibold text-lg mt-2 hover:bg-blue-800 transition opacity-50 cursor-not-allowed">Lanjutkan Pembayaran</button>
        </form>

        <!-- Payment Details Modal -->
        <div id="payment-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-80 flex items-center justify-center z-50 p-4">
            <div class="bg-gray-800 rounded-xl shadow-lg p-8 w-full max-w-md relative">
                <button id="close-payment-modal" class="absolute top-4 right-4 text-gray-500 hover:text-white text-2xl">&times;</button>
                <div class="text-center">
                    <h3 id="payment-modal-title" class="text-xl font-semibold text-gray-200 mb-2">Detail Pembayaran</h3>
                    <p class="text-gray-400 text-sm mb-4">Total Pembayaran: <strong id="payment-modal-amount" class="text-white"></strong></p>
                    <div id="payment-modal-content" class="mb-4">
                        <!-- Content will be injected by JS -->
                    </div>
                    <p id="payment-modal-instruction" class="text-center mt-4 text-gray-400 text-sm"></p>
                </div>
            </div>
        </div>

        <script>
            (function(){
                const topupForm = document.getElementById('topup-form');
                const nominalButtons = document.querySelectorAll('.nominal-item');
                const paymentButtons = document.querySelectorAll('.payment-item');
                const nominalInput = document.getElementById('nominal_id');
                const paymentInput = document.getElementById('payment_method_id');
                const submitBtn = document.getElementById('submit-btn');

                // Modal elements
                const paymentModal = document.getElementById('payment-modal');
                const closePaymentModalBtn = document.getElementById('close-payment-modal');
                const paymentModalTitle = document.getElementById('payment-modal-title');
                const paymentModalAmount = document.getElementById('payment-modal-amount');
                const paymentModalContent = document.getElementById('payment-modal-content');
                const paymentModalInstruction = document.getElementById('payment-modal-instruction');

                function updateSubmitState(){
                    if(nominalInput.value && paymentInput.value){
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50','cursor-not-allowed');
                    } else {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50','cursor-not-allowed');
                    }
                }

                nominalButtons.forEach(btn => {
                    btn.addEventListener('click', function(e){
                        e.preventDefault();
                        nominalButtons.forEach(b => b.classList.remove('ring-4','ring-blue-400'));
                        this.classList.add('ring-4','ring-blue-400');
                        nominalInput.value = this.dataset.id;
                        updateSubmitState();
                    });
                });

                paymentButtons.forEach(btn => {
                    if(btn.disabled) return;
                    btn.addEventListener('click', function(e){
                        e.preventDefault();
                        paymentButtons.forEach(b => b.classList.remove('ring-4','ring-blue-400'));
                        this.classList.add('ring-4','ring-blue-400');
                        paymentInput.value = this.dataset.id;
                        updateSubmitState();
                    });
                });

                topupForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Memproses...';

                    const formData = new FormData(this);
                    
                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            alert(data.error);
                            return;
                        }

                        paymentModalTitle.innerText = `Pembayaran via ${data.display_name}`;
                        paymentModalAmount.innerText = `Rp ${new Intl.NumberFormat('id-ID').format(data.amount)}`;
                        paymentModalInstruction.innerText = data.instruction;

                        let contentHtml = '';
                        if (data.type === 'QRIS') {
                            contentHtml = `<div class="bg-white p-2 rounded-lg inline-block"><img src="${data.data}" alt="QRIS Code" class="mx-auto rounded-md w-64 h-64"></div>`;
                        } else if (data.type === 'Virtual Account' || data.type === 'Bank Transfer') {
                            contentHtml = `
                                <div class="bg-gray-700 p-4 rounded-lg">
                                    <p class="text-white text-2xl font-bold tracking-widest">${data.data}</p>
                                </div>
                            `;
                        }
                        
                        paymentModalContent.innerHTML = contentHtml;
                        paymentModal.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    })
                    .finally(() => {
                        submitBtn.disabled = false; // Re-enable button
                        submitBtn.innerHTML = 'Lanjutkan Pembayaran';
                    });
                });

                closePaymentModalBtn.addEventListener('click', () => paymentModal.classList.add('hidden'));

                // initialize
                updateSubmitState();
            })();
        </script>
    </div>
</div>
@endsection
