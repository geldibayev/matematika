@extends('adminlte::page')

@section('title', 'Paydalanıwshılar dizimi')
@section('plugins.Datatables', true)
@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Paydalanıwshılar dizimi</h1>
        <a href="{{ route('user.create') }}" class="btn btn-primary">+ Jaratiw</a>
    </div>
@endsection

@section('content')
    @php
        $heads = [
            'ID',
            'Paydalanıwshı atı',
            'email adres',
            'Roli',
            'Jaratılǵan sáne',
            'Aqırǵı jańalanǵan sáne',
            ['label' => 'Ámeller', 'no-export' => true, 'width' => 6],
        ];

        $config = [
            'order' => [[0, 'asc']],
            'columns' => [null, null, null, null, null, null, ['orderable' => false]],
            'language' => config('datatable'),
        ];
    @endphp
    <x-adminlte-datatable id="table" :heads="$heads" :config="$config" theme="light" striped hoverable bordered>
        @foreach($users as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->name }}</td>
                <td>{{ $row->email }}</td>
                @foreach ($row->roles->pluck('name') as $role)
                    <td>{{ $role }}</td>
                @endforeach
                <td>{{ $row->created_at->format('d.m.Y, H:i:s') }}</td>
                <td>{{ $row->updated_at->format('d.m.Y, H:i:s') }}</td>
                <td>
                    <div class="d-flex">
                        <a href="{{ route('user.edit', $row->id) }}"
                           class="btn btn-xs btn-warning text-white mx-1 p-1" title="O‘zgartirish"><i
                                class="fa fa-lg pt-1 fa-pen"></i></a>
                        <a href="{{ route('user.show', $row->id) }}"
                           class="btn btn-xs btn-info text-white mx-1 p-1" title="O‘zgartirish"><i
                                class="fa fa-lg pt-1 fa-eye"></i></a>
                        <form action="{{ route('user.destroy', $row->id) }}" method="post"
                              onclick="return confirm('Ma‘lumotni o‘chirishni xohlaysizmi?')">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-xs btn-danger text-white mx-1 p-1"><i
                                    class="fa fa-lg pt-1 fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-adminlte-datatable>
@endsection

