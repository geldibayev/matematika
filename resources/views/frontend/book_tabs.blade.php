<ul class="nav nav-tabs nav-fill mb-4 fw-bold">
    @foreach([1 => 'Birinshi kitap', 2 => 'Ekinshi kitap'] as $number => $title)
        <li class="nav-item">
            <a href="{{ request()->url() }}?book={{ $number }}"
               class="nav-link @if($number === $book) active @endif"
               style="color: {{ $number === $book ? '#f35525' : '#6c757d' }}"
               @if($number === $book) aria-current="page" @endif>
                {{ $title }}
                <small>({{ $book_counts[$number] ?? 0 }})</small>
            </a>
        </li>
    @endforeach
</ul>
