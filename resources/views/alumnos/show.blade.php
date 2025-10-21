@extends('layout')

@section('content')
<div class="container">
    <h2>Detalle del Alumno</h2>

    <div class="card">
        <div class="card-header">
            Información de: <strong>{{ $alumno->nombre }}</strong>
        </div>
        <div class="card-body">
            <p><strong>Código:</strong> {{ $alumno->codigo }}</p>
            <p><strong>Nombre Completo:</strong> {{ $alumno->nombre }}</p>
            <p><strong>Correo Electrónico:</strong> {{ $alumno->correo }}</p>
            <p><strong>Fecha de Nacimiento:</strong> {{ $alumno->fecha_nacimiento }}</p>
            <p><strong>Sexo:</strong> {{ $alumno->sexo }}</p>
            <p><strong>Carrera:</strong> {{ $alumno->carrera }}</p>
            <p><strong>Fecha de Creación:</strong> {{ $alumno->created_at }}</p>
            <p><strong>Última Actualización:</strong> {{ $alumno->updated_at }}</p>
        </div>
    </div>

    <a href="{{ route('alumnos.index') }}" class="btn" style="background-color: #6c757d; margin-top: 20px;">Volver a la Lista</a>
</div>

{{-- Estilos para la tarjeta de detalle --}}
<style>
    .container { max-width: 700px; margin: 20px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .card { border: 1px solid #ddd; border-radius: 8px; margin-top: 20px; }
    .card-header { background-color: #f7f7f7; padding: 15px; border-bottom: 1px solid #ddd; border-radius: 8px 8px 0 0; }
    .card-body { padding: 20px; }
    .card-body p { margin: 0 0 10px; line-height: 1.6; }
    .btn { padding: 10px 15px; color: white; text-decoration: none; border-radius: 5px; display: inline-block; border: none; cursor: pointer; }
</style>
@endsection