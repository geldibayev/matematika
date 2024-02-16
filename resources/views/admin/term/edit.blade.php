@extends('adminlte::page')
@section('title', $term->term_qq . ' ózgertiw')
@section('plugins.Select2', true)
@section('plugins.BsCustomFileInput', true)
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.css" integrity="sha384-GvrOXuhMATgEsSwCs4smul74iXGOixntILdUW9XmUC6+HX0sLNAK3q71HotJqlAn" crossorigin="anonymous">
@stop
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Termin jaratıw" maximizable theme="primary" icon="fas fa-fw fa-square-root-alt">
            <form action="{{ route('terms.update', $term->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <x-adminlte-input name="term_qq" label="Termin qaraqalpaq tilinde:" placeholder="Mısalı: AKSIOMA"
                                      value="{{ $term->term_qq }}"
                                      fgroup-class="col-md-6" class="{{ $errors->has('term_qq') ? 'is-invalid' : '' }}"/>
                    <x-adminlte-input name="term_ru" label="Termin rus tilinde:" placeholder="Mısalı: AKSIOMA"
                                      value="{{ $term->term_ru }}"
                                      fgroup-class="col-md-6" class="{{ $errors->has('term_ru') ? 'is-invalid' : '' }}"/>
                    <x-adminlte-input name="term_en" label="Termin anglichan tilinde:" placeholder="Mısalı: AKSIOMA"
                                      value="{{ $term->term_en }}"
                                      fgroup-class="col-md-6" class="{{ $errors->has('term_en') ? 'is-invalid' : '' }}"/>
                    <x-adminlte-select2 name="category_id" label="Kategoriyanı saylań: {{ $category->id === $term->category_id }}"
                                        fgroup-class="col-md-3" data-placeholder="Saylań ...">
                                        <option/>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id === $term->category_id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                        @endforeach
                    </x-adminlte-select2>
                    <x-adminlte-input-file name="img" fgroup-class="col-md-3" label="Súwret" igroup-size="md" placeholder="Súwret saylań ...">
                        <x-slot name="prependSlot">
                            <div class="input-group-text bg-primary">
                                <i class="fas fa-upload"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input-file>
                </div>
                <div class="row">
                    <x-adminlte-textarea name="katex" rows=10 label="Tiykarǵı tekstti kiritiń:" fgroup-class="col-md-12"
                                         placeholder="Tiykarǵı tekstti kiritiń">
                        {{ $term->katex }}
                    </x-adminlte-textarea>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p id="formula">{{ $term->katex }}</p>
                    </div>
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
        let opt = {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false},
                {left: '\\(', right: '\\)', display: false},
                {left: '\\[', right: '\\]', display: true}
            ],
            throwOnError : false
        };
        document.addEventListener('DOMContentLoaded', function() {
            renderMathInElement(document.getElementById('formula'), opt);
        });
        document.getElementById('katex').addEventListener('input', function() {
            let formula = document.getElementById('formula');
            formula.innerText = this.value;
            renderMathInElement(document.getElementById('formula'), opt);
        });
    </script>
@endsection
@section('js')
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.js" integrity="sha384-cpW21h6RZv/phavutF+AuVYrr+dA8xD9zs6FwLpaCct6O9ctzYFfFr4dgmgccOTx" crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/contrib/auto-render.min.js" integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05" crossorigin="anonymous"></script>
@stop
