@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1 text-navy">Edit Operator</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
                <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('employees.update', $employee) }}"
                method="POST"
                enctype="multipart/form-data"
                novalidate>
                @csrf
                @method('PUT')
                @include('employees._form', ['employee' => $employee])
            </form>
        </div>
    </div>
@endsection
