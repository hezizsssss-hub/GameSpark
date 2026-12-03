<x-layout.base>
    <form action="{{ route('games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="name">name</label>
        <input type="text" id="name" name="name" required value="{{ old('name', $game->name) }}">

        <label for="description">description</label>
        <input type="text" id="description" name="description" value="{{ old('description', $game->description) }}">

        <label for="img">Kiez game img</label>
        <input type="file" id="img" name="img" accept="image/png, image/jpeg" />

        <label for="price">price</label>
        <input type="number" step="0.01" id="price" name="price" required value="{{ old('price', $game->price) }}">

        <button type="submit">Submit</button>
    </form>
</x-layout.base>
