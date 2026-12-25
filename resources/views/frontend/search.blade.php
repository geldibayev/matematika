<div class="video hero">
    <div class="container">
        @hasSection('heading')
            <h2 class="text-center fw-bold mb-3">@yield('heading')</h2>
        @endif
        <form id="termSearch" class="term-search" action="{{ route('search') }}" role="search">
            <div class="form-floating">
                <input type="search" class="form-control" id="searchInput" autocomplete="off"
                       placeholder="Qanday termin izleymiz?">
                <label for="searchInput">Qanday termin izleymiz? (qq, ru, en)</label>
            </div>
            <div class="term-search-results" aria-live="polite" hidden></div>
        </form>
    </div>
</div>
