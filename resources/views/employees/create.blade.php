@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1 text-navy">Add Operator</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Operators</a></li>
                <li class="breadcrumb-item active">Add</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('employees.store') }}"
                method="POST"
                enctype="multipart/form-data"
                novalidate>
                @csrf
                @include('employees._form')
            </form>
        </div>
    </div>
@endsection
