<x-layout.base>

    <h1>Shopping Cart</h1>

    @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    @if (session('error'))
        <script>
            alert("{{ session('error') }}");
        </script>
    @endif

    @php
        $total = 0;
    @endphp

    @foreach ($cart as $id => $item)

        <h2>{{ $item['name'] }}</h2>

        <p>Price: {{ $item['price'] }} €</p>

        <p>Quantity: {{ $item['quantity'] }}</p>

        <p>Subtotal: {{ $item['price'] * $item['quantity'] }} €</p>

        @php
            $total += $item['price'] * $item['quantity'];
        @endphp

        <form action="{{ route('cart.remove', $id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Remove</button>
        </form>

    @endforeach

    <h2>Total: {{ $total }} €</h2>

    <form action="{{ route('cart.buy') }}" method="POST">
        @csrf
        <button type="submit">Buy</button>
    </form>

</x-layout.base>
