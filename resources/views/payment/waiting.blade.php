<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-[85vh] flex items-center justify-center px-4 relative">
        
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 text-center border border-gray-100 relative overflow-hidden" id="waiting-screen">
            
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gray-100">
                <div id="progress-bar" class="h-full bg-[#4caf50] w-full transition-all duration-1000 ease-linear"></div>
            </div>

            <div class="relative w-24 h-24 mx-auto mb-6 mt-4">
                <div class="absolute inset-0 bg-[#4caf50] rounded-full animate-ping opacity-20"></div>
                <div class="absolute inset-2 bg-[#4caf50] rounded-full animate-ping opacity-40 animation-delay-300"></div>
                <div class="absolute inset-0 bg-white rounded-full flex items-center justify-center border-4 border-[#4caf50] shadow-md z-10">
                    <svg class="w-10 h-10 text-[#4caf50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-2xl font-black text-gray-900 mb-2">Check Your Phone</h2>
            <p class="text-gray-500 mb-6 leading-relaxed text-sm">
                We've sent an M-Pesa prompt to <br>
                <span class="inline-block mt-1 px-3 py-1 bg-gray-100 rounded-md font-mono text-gray-800 font-bold tracking-wider">{{ $order->phone_number }}</span>
            </p>

            <div class="bg-[#4caf50]/10 border border-[#4caf50]/20 rounded-xl p-5 mb-2">
                <p class="text-sm text-gray-700 mb-1">Please enter your PIN to complete the payment of</p>
                <p class="text-2xl font-black text-[#4caf50]">Ksh {{ number_format($order->total_amount) }}</p>
            </div>

            <div class="mt-6 flex flex-col items-center justify-center gap-2">
                <div class="flex items-center gap-2 text-sm font-semibold text-gray-600">
                    <svg class="w-4 h-4 text-gray-400 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Waiting for confirmation... <span id="countdown-timer" class="text-[#4caf50] font-bold w-6 text-left">45s</span>
                </div>
                <p class="text-xs text-gray-400 mb-2">Didn't get the prompt? Wait for the timer to try again.</p>
            </div>

            <div class="pt-5 mt-2 border-t border-gray-100">
                <button onclick="cancelPayment()" class="px-8 py-2.5 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold rounded-full border border-gray-200 transition-colors shadow-sm text-sm tracking-wide">
                    Cancel Payment
                </button>
            </div>
        </div>

        <div id="timeout-modal" class="fixed inset-0 z-50 flex items-center justify-center px-4 hidden">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
            
            <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-8 relative z-10 transform scale-95 opacity-0 transition-all duration-300" id="modal-content">
                
                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                
                <h2 class="text-2xl font-black text-gray-900 text-center mb-2" id="modal-title">Request Timed Out</h2>
                <p class="text-gray-500 text-center text-sm mb-8 leading-relaxed" id="modal-desc">
                    We didn't receive a confirmation from Safaricom. Don't worry, your order is safely saved!
                </p>

                <div class="space-y-3">
                    <a href="{{ route('payment.select', $order->id) }}" class="w-full block text-center bg-[#2563eb] text-white font-bold py-3.5 rounded-xl hover:bg-blue-700 transition shadow-md">
                        Try Again
                    </a>
                    <a href="{{ route('dashboard') }}" class="w-full block text-center bg-gray-50 text-gray-600 font-bold py-3.5 rounded-xl hover:bg-gray-100 border border-gray-200 transition">
                        Pay Later from Dashboard
                    </a>
                </div>
            </div>
        </div>

    </div>

    <script>
        const statusUrl = "{{ route('payment.status', $order->id) }}";
        const dashboardUrl = "{{ route('dashboard') }}";
        const paymentSelectUrl = "{{ route('payment.select', $order->id) }}"; // NEW: URL for canceling
        
        let timeLeft = 45; // 45 seconds total
        const timerElement = document.getElementById('countdown-timer');
        const progressBar = document.getElementById('progress-bar');
        
        // --- 1. Show Modal Function ---
        function showModal(title, desc) {
            clearInterval(pollingInterval); 
            clearInterval(countdownInterval);
            
            document.getElementById('modal-title').innerText = title;
            document.getElementById('modal-desc').innerText = desc;
            
            const modal = document.getElementById('timeout-modal');
            const content = document.getElementById('modal-content');
            
            modal.classList.remove('hidden');
            // Slight delay to allow display:block to apply before animating opacity
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 50);
        }

        // --- 2. Manual Cancel Action ---
        function cancelPayment() {
            clearInterval(pollingInterval); 
            clearInterval(countdownInterval);
            // Redirect back to payment selection method
            window.location.href = paymentSelectUrl;
        }

        // --- 3. The 45-Second Visual Countdown ---
        const countdownInterval = setInterval(() => {
            timeLeft--;
            timerElement.innerText = timeLeft + 's';
            
            // Shrink the progress bar
            const percentage = (timeLeft / 45) * 100;
            progressBar.style.width = percentage + '%';

            if (timeLeft <= 0) {
                showModal('Request Timed Out', 'We did not receive confirmation from Safaricom in time. Your order is safe. Please try pushing the prompt again.');
            }
        }, 1000);

        // --- 4. The Polling Logic (Checks server every 3 seconds) ---
        const pollingInterval = setInterval(() => {
            fetch(statusUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'completed') {
                        clearInterval(pollingInterval);
                        clearInterval(countdownInterval);
                        // Payment success! Redirect to dashboard
                        window.location.href = dashboardUrl;
                    } 
                    else if (data.status === 'failed' || data.status === 'cancelled') {
                        showModal('Payment Canceled', 'The M-Pesa prompt was canceled or failed. You can try again or use a different payment method.');
                    }
                })
                .catch(error => console.error('Polling error:', error));

        }, 3000); 
    </script>
</x-app-layout>