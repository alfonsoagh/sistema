@extends('app')
@section('title', 'Sistema - Categorías')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/mantenimiento.css') }}">    
@endpush

@section('contenido')
    <h2 class="texto-rojo">Categorías</h2>
    <p class="descripcion">Gestión de categorías de productos.</p>
@endsection

@push('scripts')
    <script src="{{ asset('js/mantenimiento.js') }}"></script>
@endpush
