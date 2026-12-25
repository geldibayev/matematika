@extends('adminlte::page')

@section('title', 'Terminler dizimi')
@section('plugins.Datatables', true)
@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Terminler dizimi</h1>
        <a href="{{ route('terms.create') }}" class="btn btn-primary">+ Jaratiw</a>
    </div>
@endsection

@section('content')
    @php
        $heads = [
            'ID',
            'Termin atı',
            'Kategoriyası',
            'Kitap',
            'Kim tárepinen kiritilgen',
            'Jaratılǵan sáne',
            'Aqırǵı jańalanǵan sáne',
            ['label' => 'Ámeller', 'no-export' => true, 'width' => 6],
        ];

        $config = [
            'order' => [[1, 'asc']],
            'columns' => [null, null, null, null, null, null, null, ['orderable' => false]],
            'language' => config('datatable'),
        ];
    @endphp
    <x-adminlte-datatable id="table" :heads="$heads" :config="$config" theme="light" striped hoverable bordered>
        @foreach($terms as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td data-order="{{ $loop->index }}">{{ $row->term_qq }}</td>
                <td>{{ $row->category->category_name }}</td>
                <td>{{ \App\Models\Term::BOOKS[$row->book_id] }}</td>
                <td>{{ $row->user->name }}</td>
                <td>{{ $row->created_at->format('d.m.Y, H:i:s') }}</td>
                <td>{{ $row->updated_at->format('d.m.Y, H:i:s') }}</td>
                <td>
                    <div class="d-flex">
                        <a href="{{ route('terms.edit', $row->id) }}"
                           class="btn btn-xs btn-warning text-white mx-1 p-1" title="Ózgertiw"><i
                                class="fa fa-lg pt-1 fa-pen"></i></a>
                        <a href="{{ route('terms.show', $row->id) }}"
                           class="btn btn-xs btn-info text-white mx-1 p-1" title="Kóriw"><i
                                class="fa fa-lg pt-1 fa-eye"></i></a>
                        <form action="{{ route('terms.destroy', $row->id) }}" method="post"
                              onclick="return confirm('Ma‘lumotni o‘chirishni xohlaysizmi?')">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-xs btn-danger text-white mx-1 p-1"><i
                                    class="fa fa-lg pt-1 fa-trash" title="Óshiriw"></i></button>
                        </form>
                        <a href="{{ route('terms.image.get', $row->id) }}" class="btn btn-xs btn-primary text-white mx-1 p-1" title="Súwret qosıw">
                            <i class="fa fa-lg pt-1 fa-image"></i>
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-adminlte-datatable>
@endsection

