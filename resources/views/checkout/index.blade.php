<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-6">Complete Your Purchase</h3>
                    
                    <!-- Order Summary -->
                    <div class="mb-8">
                        <h4 class="font-medium mb-4">Order Summary</h4>
                        <div class="border rounded-lg p-4">
                            @foreach($ebooks as $ebook)
                                <div class="flex justify-between items-center py-2 border-b last:border-b-0">
                                    <div>
                                        <h5 class="font-medium">{{ $ebook->title }}</h5>
                                        <p class="text-sm text-gray-600">by {{ $ebook->author }}</p>
                                        @php
                                            $quantity = is_array($cart[$ebook->id]) ? $cart[$ebook->id]['quantity'] : $cart[$ebook->id];
                                        @endphp
                                        <p class="text-sm text-gray-500">Quantity: {{ $quantity }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-medium">${{ number_format($ebook->price * $quantity, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                            <div class="flex justify-between items-center pt-4 text-lg font-semibold">
                                <span>Total:</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="mb-6">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-800 mb-2">Important Terms</h4>
                            <ul class="text-sm text-yellow-700 space-y-1">
                                <li>• All digital products sales are final - no returns or refunds</li>
                                <li>• Each e-book can be downloaded up to 5 times</li>
                                <li>• Download links expire after 1 year from purchase</li>
                                <li>• You must create an account to complete your purchase</li>
                            </ul>
                        </div>
                    </div>



                    <!-- Payment Method Selection -->
                    <div class="space-y-6">
                        <!-- Stripe Payment -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-medium mb-4">💳 Pay with Card</h4>
                            <form id="stripe-form" action="{{ route('checkout.stripe') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="terms_accepted" value="1" required class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-700">
                                            I accept the terms and conditions and no-return policy
                                        </span>
                                    </label>
                                </div>
                                <div id="card-element" class="p-3 border rounded-md">
                                    <!-- Stripe Elements will create form elements here -->
                                </div>
                                <div id="card-errors" role="alert" class="text-red-600 text-sm mt-2"></div>
                                <button type="submit" id="submit-stripe" class="w-full mt-4 bg-indigo-600 text-white py-3 px-4 rounded-md hover:bg-indigo-700 disabled:opacity-50">
                                    Pay ${{ number_format($total, 2) }} with Card
                                </button>
                            </form>
                        </div>

                        <div class="text-center text-gray-500">
                            <span>or</span>
                        </div>

                        <!-- PayPal Payment -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-medium mb-4">🅿️ Pay with PayPal</h4>
                            <form action="{{ route('checkout.paypal') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="terms_accepted" value="1" required class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-700">
                                            I accept the terms and conditions and no-return policy
                                        </span>
                                    </label>
                                </div>
                                <button type="submit" class="w-full bg-yellow-400 text-gray-900 py-3 px-4 rounded-md hover:bg-yellow-500 font-medium">
                                    Pay ${{ number_format($total, 2) }} with PayPal
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stripe JavaScript -->
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('{{ config("services.stripe.key") }}');
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const form = document.getElementById('stripe-form');
        const submitButton = document.getElementById('submit-stripe');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            submitButton.disabled = true;
            submitButton.textContent = 'Processing...';

            const {token, error} = await stripe.createToken(cardElement);

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
                submitButton.disabled = false;
                submitButton.textContent = 'Pay ${{ number_format($total, 2) }} with Card';
            } else {
                const hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);
                form.submit();
            }
        });
    </script>
</x-app-layout>