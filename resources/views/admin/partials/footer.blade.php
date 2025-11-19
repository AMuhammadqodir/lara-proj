<footer class="bg-light text-center text-muted py-3 mt-4 border-top">
    <div class="container">
        @if($settings)
            <p class="mb-0">
                &copy; {{ date('Y') }} <a href="{{ asset('admin') }}" style="text-decoration: none; font-weight: bold;">{{ $settings->store_name }}</a>. 
                Email: {{ $settings->store_email ?? 'info@example.com' }}, 
                Phone: {{ $settings->store_phone ?? '+998 90 000 00 00' }}.
            </p>
            <p class="mb-0">
                Address: {{ $settings->store_address ?? 'Tashkent, Uzbekistan' }}
            </p>
        @else
            <p class="mb-0">&copy; {{ date('Y') }} MiniShop. All rights reserved.</p>
        @endif
    </div>
</footer>
