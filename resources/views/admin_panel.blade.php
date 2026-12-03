<x-layout.base>
        <a class="button" href="{{ route('games.create') }}">+ Game toevogen</a>
    <x-zoek_balk />

    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($games as $game)
                <tr>
                    <td>{{ $game->name }}</td>
                    <td>{{ $game->price }} €</td>
                    <td class="actions">
                        <a href="{{ route('games.edit', $game->id) }}">Edit</a>

                        <form action="{{ route('games.destroy', $game->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $games->links() }}
</x-layout.base>
