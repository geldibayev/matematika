<ul class="nav nav-tabs nav-fill flex-nowrap mb-4 fw-bold">
    @foreach(\App\Models\Term::BOOKS as $number => $title)
        <li class="nav-item">
            <a href="{{ request()->url() }}?book={{ $number }}"
               class="nav-link px-1 @if($number === $book) active @endif"
               style="color: {{ $number === $book ? '#f35525' : '#6c757d' }}"
               @if($number === $book) aria-current="page" @endif>
                {{ $title }}
                <small>({{ $book_counts[$number] ?? 0 }})</small>
            </a>
        </li>
    @endforeach
</ul>
