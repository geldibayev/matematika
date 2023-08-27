@extends('adminlte::page')
@section('title', 'Termin jaratıw')
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.css" integrity="sha384-GvrOXuhMATgEsSwCs4smul74iXGOixntILdUW9XmUC6+HX0sLNAK3q71HotJqlAn" crossorigin="anonymous">
@stop
@section('plugins.Select2', true)
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Termin jaratıw" maximizable theme="primary" icon="fas fa-fw fa-square-root-alt">
            <div class="col-md-12">
                <table class="table table-striped table-bordered">
                    <tbody>
                    <tr>
                        <th>Termin qaraqalpaq tilinde:</th>
                        <td>{{ $term->term_qq }}</td>
                    </tr>
                    <tr>
                        <th>Termin rus tilinde:</th>
                        <td>{{ $term->term_ru }}</td>
                    </tr>
                    <tr>
                        <th>Termin anglishan tilinde:</th>
                        <td>{{ $term->term_en }}</td>
                    </tr>
                    <tr>
                        <th>Jaratılǵan sáne:</th>
                        <td>{{ $term->created_at }}</td>
                    </tr>
                    <tr>
                        <th>Aqırǵı ózgeris kiritilgen sáne:</th>
                        <td>{{ $term->updated_at }}</td>
                    </tr>
                    <tr>
                        <th>Kategoriyasi:</th>
                        <td>{{ $term->category->category_name }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" id="formula">{{ $term->katex }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-4 offset-4">
                <a href="{{ route('term.index') }}" class="btn btn-primary w-100">Terminler dizimine qaytiw</a>
            </div>
        </x-adminlte-card>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            renderMathInElement(document.getElementById('formula'), {
                delimiters: [
                    {left: '$$', right: '$$', display: true},
                    {left: '$', right: '$', display: false},
                    {left: '\\(', right: '\\)', display: false},
                    {left: '\\[', right: '\\]', display: true}
                ],
                throwOnError : false
            });
        });
    </script>
@endsection
@section('js')
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.js" integrity="sha384-cpW21h6RZv/phavutF+AuVYrr+dA8xD9zs6FwLpaCct6O9ctzYFfFr4dgmgccOTx" crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/contrib/auto-render.min.js" integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05" crossorigin="anonymous"></script>
@stop

