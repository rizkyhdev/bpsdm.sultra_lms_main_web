@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.artikel.index') }}">Artikel</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit Artikel</li>
@endsection

@section('admin_content')
    <form action="{{ route('admin.artikel.update', $article) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.artikel._form', ['submitLabel' => 'Simpan Perubahan'])
    </form>
@endsection
