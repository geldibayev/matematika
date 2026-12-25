<ul class="nav nav-fill flex-nowrap mb-3 fw-bold book-tabs">
    @foreach(\App\Models\Term::BOOKS as $number => $title)
        <li class="nav-item">
            <a href="{{ request()->url() }}?book={{ $number }}"
               class="nav-link px-1 @if($number === $book) active @endif"
               @if($number === $book) aria-current="page" @endif>
                {{ $title }}
                <small>({{ $book_counts[$number] ?? 0 }})</small>
            </a>
        </li>
    @endforeach
</ul>
