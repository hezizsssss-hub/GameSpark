<x-layout.base>
<p>hi</p>
<p>{{$game -> name}}</p>
<p>{{$game -> price}}</p>
<img src="{{ asset($game->img) }}" alt="{{ $game->name }}">
<p>{{$game -> description}}</p>
</x-layout.base>
