<x-layout.base>
<form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label for="name">name</label>
    <input type="text" id="name" name="name" required>

    <label for="description">description</label>
    <input type="text" id="description" name="description">

    <label for="img">Kiez game img</label>
    <input type="file" id="img" name="img" accept="image/png, image/jpeg" required />


    <label for="price">price</label>
    <input type="number" step="0.01" id="price" name="price" required>

    <button type="submit">Submit</button>
</form>
</x-layout.base>

