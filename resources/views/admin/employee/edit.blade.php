@extends('adminlte::page')

@section('title', 'Munkatárs szerkesztése')

@section('content_header')
    <h3></h3>
@stop

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }} <br>
            @endforeach
        </div>
    @endif

    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title mt-1">{{ $employee->name }} szerkesztése</h3>
        </div>

        <form action="{{ route('admin.employee.update', $employee) }}" method="POST" enctype="multipart/form-data" class="form-horizontal">
            @csrf
            @method('PUT')

            @include('admin.employee._form', ['employee' => $employee])

            <div class="card-footer">
                <button type="submit" class="btn btn-success">Mentés</button>
                <a href="{{ route('admin.employee.index') }}" class="btn btn-default float-right">Mégse</a>
            </div>
        </form>
    </div>

@stop
