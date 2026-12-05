@extends('layouts.admin')

@section('title', 'Tulis Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.artikel.index') }}">Artikel</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tulis Artikel</li>
@endsection

@section('admin_content')
    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.artikel._form', ['submitLabel' => 'Simpan Artikel'])
    </form>
@endsection
