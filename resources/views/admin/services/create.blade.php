@extends('admin.layout.app')

@section('main')
    @include('admin.services._form', [
        'title' => 'ایجاد خدمت جدید',
        'action' => route('admin.services.store'),
        'method' => null,
    ])
@endsection
