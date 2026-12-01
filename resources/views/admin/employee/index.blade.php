@extends('adminlte::page')

@section('title', 'Munkatársaink')

@section('content_header')
    <h1>Munkatársaink</h1>
@stop

@section('content')

    <div class="row">
        <div class="col-sm-4">
            <a href="{{ route('admin.employee.create') }}" class="btn btn-success mb-3">
                <i class="fas fa-plus-square"></i> Munkatárs hozzáadása
            </a>
        </div>
        <div class="col-sm-8">
            @if (session('success'))
                <div class="alert alert-warning alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Munkatársak listája</h3>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px">Fotó</th>
                        <th>Név</th>
                        <th>Beosztás</th>
                        <th>Telefon</th>
                        <th>Email</th>
                        <th style="width: 80px">Sorrend</th>
                        <th style="width: 90px">Látható</th>
                        <th style="width: 150px"></th>
                        <th style="width: 120px"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>
                                <img src="{{ $employee->photo ? asset($employee->photo) : asset('default.png') }}"
                                    alt="{{ $employee->name }}"
                                    style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            </td>
                            <td class="align-middle">{{ $employee->name }}</td>
                            <td class="align-middle">{{ $employee->position }}</td>
                            <td class="align-middle">{{ $employee->phone }}</td>
                            <td class="align-middle">{{ $employee->email }}</td>
                            <td class="align-middle">{{ $employee->sort_order }}</td>
                            <td class="align-middle">
                                @if ($employee->is_active)
                                    <span class="badge badge-success">Igen</span>
                                @else
                                    <span class="badge badge-secondary">Nem</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <a href="{{ route('admin.employee.edit', $employee) }}"
                                    class="btn btn-outline-success btn-block btn-sm">
                                    <i class="fas fa-edit mr-2"></i> Szerkesztés
                                </a>
                            </td>
                            <td class="align-middle">
                                <form method="POST" action="{{ route('admin.employee.destroy', $employee) }}"
                                    onsubmit="return confirm('Biztosan törli a munkatársat?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-block btn-sm">
                                        <i class="fa fa-trash mr-2"></i> Törlés
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Még nincs munkatárs hozzáadva.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@stop

@section('css')
    <style>
        .alert {
            padding: 0.35rem 1.25rem !important;
        }
        .alert-dismissible .close {
            padding: 0.35rem 1.25rem !important;
        }
    </style>
@stop
