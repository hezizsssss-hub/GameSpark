<nav>
    <div class="logo">GameSpark</div>

    <a href="{{ route('admin') }}">AdminPanel</a>
    <a href="{{ route('games') }}">Games</a>
    <a href="{{ route('over_ons') }}">Over ons</a>

    <a href="{{ route('user') }}" aria-label="User" title="User">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 21v-2a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v2"></path>
        </svg>
    </a>

    <a href="{{ route('cart') }}" aria-label="Cart" title="Cart">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
    </a>
</nav>
