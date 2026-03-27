<x-app-layout> 
    <style>
        /* Custom Radio Button Styling */
        .custom-radio-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 0;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .custom-radio {
            appearance: none;
            -webkit-appearance: none;
            width: 24px;
            height: 24px;
            border: 2px solid #ddd;
            border-radius: 50%;
            outline: none;
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .custom-radio:checked {
            border-color: #e03a3c;
            background-color: #e03a3c;
        }

        .custom-radio:checked::after {
            content: '';
            width: 10px;
            height: 5px;
            border-left: 2px solid white;
            border-bottom: 2px solid white;
            transform: rotate(-45deg);
            position: absolute;
            top: 6px;
        }

        .phone-display {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            padding: 15px 0 20px 0;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: all 0.3s ease-in-out;
        }

        .phone-display.active {
            max-height: 120px;
            opacity: 1;
        }

        /* Container for the editable input to make it look clean */
        .phone-input-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            background: #fafafa;
            transition: border-color 0.2s, background 0.2s;
        }

        .phone-input-wrapper:focus-within {
            border-color: #e03a3c;
            background: #fff;
        }

        .phone-input-field {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-family: monospace;
            font-size: 15px;
            font-weight: 600;
            color: #333;
            letter-spacing: 0.5px;
        }

        /* CSS for the loading spinner */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            animation: spin 1s linear infinite;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
            display: none; /* Hidden by default */
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <div style="min-height: 100vh; background-color: #f9f9fc; display: flex; align-items: center; justify-content: center; padding: 20px;">
        
        <div style="max-width: 480px; width: 100%; background: #ffffff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); padding: 35px;">
            
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                <div>
                    <h2 style="font-size: 20px; font-weight: 700; color: #111; margin-bottom: 4px;">Payment Method</h2>
                    <p style="color: #999; font-size: 13px; font-weight: 400;">Trusted Payment, 100% Money Back Guarantee</p>
                </div>
                <a href="{{ route('dashboard') }}" style="color: #aaa; text-decoration: none; font-size: 24px; line-height: 1; font-weight: 300;">&times;</a>
            </div>

            <div style="width: 100%; height: 1px; background: #f0f0f0; margin-top: 20px;"></div>

            <form id="payment-form" action="{{ route('payment.gateway', $order->id) }}" method="POST">
                @csrf

                <label class="custom-radio-container" onclick="togglePhoneDisplay('paypal')">
                    <div style="display: flex; align-items: center; gap: 18px;">
                        <div style="width: 40px; height: 28px; background: #f8f9fa; border: 1px solid #eaeaea; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #003087; font-weight: 800; font-style: italic; font-size: 12px; letter-spacing: -0.5px;">PayPal</span>
                        </div>
                        <span style="font-size: 15px; font-weight: 600; color: #222;">PayPal Checkout</span>
                    </div>
                    <input type="radio" name="payment_method" value="paypal" class="custom-radio" required>
                </label>

                <label class="custom-radio-container" style="border-bottom: none;" onclick="togglePhoneDisplay('mpesa')">
                    <div style="display: flex; align-items: center; gap: 18px;">
                        <div style="width: 40px; height: 28px; background: #fff; border: 1px solid #eaeaea; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #4caf50; font-weight: 800; font-size: 10px; letter-spacing: -0.5px;">M-PESA</span>
                        </div>
                        <span style="font-size: 15px; font-weight: 600; color: #222;">Via Seremala Hodari</span>
                    </div>
                    <input type="radio" name="payment_method" value="mpesa" class="custom-radio" id="mpesa-radio" required checked>
                </label>

                <div style="width: 100%; height: 1px; background: #f0f0f0; margin-bottom: 5px;"></div>

                <div id="phone-area" class="phone-display active">
                    <div class="phone-input-wrapper">
                        <svg style="width: 18px; height: 18px; color: #666; flex-shrink: 0;" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17 2H7c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-5 18c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm3.5-4H8V4h7.5v12z"/>
                        </svg>
                        <input type="text" name="phone_number" value="{{ $order->phone_number }}" class="phone-input-field" placeholder="07XX XXX XXX">
                    </div>
                    <p style="font-size: 11px; color: #888; padding-left: 5px;">Tap the number to edit if paying with a different phone.</p>
                </div>

                <button type="submit" id="proceed-btn" style="width: 100%; background-color: #df383a; color: white; padding: 15px; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-top: 15px; box-shadow: 0 4px 12px rgba(223, 56, 58, 0.2);">
                    <span id="btn-spinner" class="spinner"></span>
                    <span id="btn-text">Proceed to Pay (Ksh {{ number_format($order->total_amount) }})</span>
                </button>
            </form>

        </div>
    </div>

    <script>
        // 1. Handle switching between KES and USD text
        function togglePhoneDisplay(method) {
            const phoneArea = document.getElementById('phone-area');
            const btnText = document.getElementById('btn-text'); 
            
            const mpesaText = 'Proceed to Pay (Ksh {{ number_format($order->total_amount) }})';
            const paypalText = 'Proceed to Pay ($ {{ number_format($usdAmount, 2) }})';

            if(method === 'mpesa') {
                phoneArea.classList.add('active');
                btnText.innerText = mpesaText;
            } else {
                phoneArea.classList.remove('active');
                btnText.innerText = paypalText;
            }
        }

        // 2. Handle the form submission (Loading state)
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            const btn = document.getElementById('proceed-btn');
            const btnText = document.getElementById('btn-text');
            const spinner = document.getElementById('btn-spinner');
            
            // Find out which radio button is currently checked
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;

            // Instantly disable the button so they can't click it twice
            btn.disabled = true;
            btn.style.backgroundColor = '#b72a2b'; // Darken the red slightly
            btn.style.cursor = 'not-allowed';
            btn.style.boxShadow = 'none';
            
            // Show the spinning animation
            spinner.style.display = 'inline-block';

            // Change the text based on their selection
            if (selectedMethod === 'mpesa') {
                btnText.innerText = 'Processing...'; // FIXED
            } else {
                btnText.innerText = 'Redirecting to PayPal...';
            }
        });
    </script>
</x-app-layout>