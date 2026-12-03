<x-layout.base>
    <x-zoek_balk />

    <div class="games">
        @foreach ($games as $game)
            <article class="game-card">
                <img src="{{ asset($game->img) }}" alt="{{ $game->name }}">

                <h2>{{ $game->name }}</h2>
                <p class="game-price">{{ $game->price }} €</p>

                <a class="button button--ghost" href="{{ route('games.details', $game->id) }}">Details</a>

                <form action="{{ route('cart.add', $game->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $game->id }}">
                    <button type="submit">Add to cart</button>
                </form>
            </article>
        @endforeach
    </div>

    {{ $games->links() }}
</x-layout.base>
