<x-mail::message>
# Order Confirmation

Hi {{ $order->user->name }},

Thank you for your purchase! Your order **{{ $order->order_number }}** has been confirmed.

## Order Details
- **Order Number:** {{ $order->order_number }}
- **Total Amount:** ${{ number_format($order->total_amount, 2) }}
- **Payment Method:** {{ ucfirst($order->payment_method) }}
- **Order Date:** {{ $order->created_at->format('M d, Y H:i') }}

## Items Purchased
@foreach($order->items as $item)
- **{{ $item->ebook->title }}** by {{ $item->ebook->author }} - ${{ number_format($item->price, 2) }}
@endforeach

## Access Your E-books

You can now access your purchased e-books in your personal library. Each e-book can be downloaded up to 5 times and links expire after 1 year.

<x-mail::button :url="route('library.index')">
Access Your Library
</x-mail::button>

**Important:** By downloading these e-books, you acknowledge and accept our no-return policy. All sales are final for digital products.

## Need Help?

If you have any questions or issues with your downloads, please contact our support team using the chat widget on our website.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
