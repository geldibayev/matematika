@extends('adminlte::page')
@section('title', 'Súwret qosıw')
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.css" integrity="sha384-GvrOXuhMATgEsSwCs4smul74iXGOixntILdUW9XmUC6+HX0sLNAK3q71HotJqlAn" crossorigin="anonymous">
@stop
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Termin jaratıw" maximizable theme="primary" icon="fas fa-fw fa-square-root-alt">
            <form action="{{ route('terms.store') }}" method="post">
                @csrf
                <div class="row">
                    <x-adminlte-input name="name" label="Termin qaraqalpaq tilinde:" placeholder="Mısalı: AKSIOMA"
                                      value="{{ old('name') }}"
                                      fgroup-class="col-md-6"
                                      class="{{ $errors->has('name') ? 'is-invalid' : '' }}"/>
                </div>
                <div class="row">
                    <x-adminlte-textarea name="content" rows=10 label="Tiykarǵı tekstti kiritiń:" fgroup-class="col-md-12"
                                         placeholder="Tiykarǵı tekstti kiritiń">{{ old('content') }}</x-adminlte-textarea>
                </div>

                <div class="row">
                    <div class="col-4 offset-4">
                        <x-adminlte-button class="btn w-100" type="submit" label="Saqlaw" theme="primary"
                                           icon="fas fa-lg fa-save"/>
                    </div>
                </div>
            </form>
        </x-adminlte-card>
    </div>
    <script>
        document.getElementById('katex').addEventListener('input', function() {
            let formula = document.getElementById('formula');
            let opt = {
                delimiters: [
                    {left: '$$', right: '$$', display: true},
                    {left: '$', right: '$', display: false},
                    {left: '\\(', right: '\\)', display: false},
                    {left: '\\[', right: '\\]', display: true}
                ],
                throwOnError : false
            };
            formula.innerText = this.value;
            renderMathInElement(document.getElementById('formula'), opt);
        });
    </script>
@endsection
@section('js')
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.js" integrity="sha384-cpW21h6RZv/phavutF+AuVYrr+dA8xD9zs6FwLpaCct6O9ctzYFfFr4dgmgccOTx" crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/contrib/auto-render.min.js" integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05" crossorigin="anonymous"></script>
@stop
