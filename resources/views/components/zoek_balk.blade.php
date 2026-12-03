<form action="{{ url()->current() }}" method="GET">

    <input type="text" name="search" placeholder="Search games..." value="{{ request('search') }}">

    <button type="submit">Search</button>
</form>
