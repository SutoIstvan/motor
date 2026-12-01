@extends('adminlte::page')

@section('title', 'Munkatárs hozzáadása')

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
            <h3 class="card-title mt-1">Munkatárs hozzáadása</h3>
        </div>

        <form action="{{ route('admin.employee.store') }}" method="POST" enctype="multipart/form-data" class="form-horizontal">
            @csrf

            @include('admin.employee._form')

            <div class="card-footer">
                <button type="submit" class="btn btn-success">Hozzáad</button>
                <a href="{{ route('admin.employee.index') }}" class="btn btn-default float-right">Mégse</a>
            </div>
        </form>
    </div>

@stop
