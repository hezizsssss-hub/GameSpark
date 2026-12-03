<x-layout.base>
    <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
    </form>
</x-layout.base>
