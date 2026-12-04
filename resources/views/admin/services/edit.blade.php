@extends('admin.layout.app')

@section('main')
    @include('admin.services._form', [
        'title' => 'ویرایش خدمت',
        'action' => route('admin.services.update', $service),
        'method' => 'PATCH',
    ])
@endsection
