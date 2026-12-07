@extends('layouts.app')
@section('title', $menu['label'])

@section('content')
    <h1>{{ $menu['icon'] }} {{ $menu['label'] }}</h1>
    <p class="lead">{{ $menu['description'] }} <span class="pill">Data dummy</span></p>

    <div class="card" style="padding: 0; overflow: hidden;">
        <table>
            <thead>
                <tr>
                    @foreach ($menu['columns'] as $column)
                        <th>{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($menu['rows'] as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="note" style="margin-top: 1rem;">
        Role yang boleh membuka menu ini:
        @foreach ($menu['roles'] as $role)
            <span class="pill">{{ config("simrs.roles.$role.label", $role) }}</span>
        @endforeach
    </p>
@endsection
