<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $term->term_qq }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.css"
          integrity="sha384-GvrOXuhMATgEsSwCs4smul74iXGOixntILdUW9XmUC6+HX0sLNAK3q71HotJqlAn" crossorigin="anonymous">
    <style>
        .img-box {
            text-align: center;
        }
    </style>
</head>
<body>
<div id="formula" style="color: #222222">
    <strong>{{ $term->term_qq }}</strong> [<em>{{ $term->term_en }}, {{ $term->term_ru }}</em>]
    &ndash; {{ $term->katex }}
    @if(!$term->images->isEmpty())
        @foreach($term->images as $image)
            <div class="img-box">
                <img src="{{ asset('/storage/' . $image->url) }}" alt="">
                <p>{{ $loop->index + 1 }}-súwret.</p>
            </div>
        @endforeach
    @endif
</div>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.js"
        integrity="sha384-cpW21h6RZv/phavutF+AuVYrr+dA8xD9zs6FwLpaCct6O9ctzYFfFr4dgmgccOTx"
        crossorigin="anonymous"></script>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/contrib/auto-render.min.js"
        integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05"
        crossorigin="anonymous"></script>
<script defer>
    document.addEventListener("DOMContentLoaded", function () {
        renderMathInElement(document.getElementById('formula'), {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false},
                {left: '\\(', right: '\\)', display: false},
                {left: '\\[', right: '\\]', display: true}
            ],
            throwOnError: false
        });
    });
</script>
</body>
</html>
