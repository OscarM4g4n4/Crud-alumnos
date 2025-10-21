@extends('layout')

@section('content')
    <div class="container">
        <h2>Lista de Alumnos</h2>

        <a href="{{ route('alumnos.create') }}" class="btn">Agregar Nuevo Alumno</a>

        <table class="table-alumnos">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Carrera</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alumnos as $alumno)
                    <tr>
                        <td>{{ $alumno->codigo }}</td>
                        <td>{{ $alumno->nombre }}</td>
                        <td>{{ $alumno->correo }}</td>
                        <td>{{ $alumno->carrera }}</td>
                        <td class="actions">
                            {{-- INICIO BOTÓN VER --}}
                            <a href="{{ route('alumnos.show', $alumno) }}" class="btn btn-show">Ver</a>
                            {{-- FIN BOTÓN VER --}}
                            
                            <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-edit">Editar</a>
                            
                            <form action="{{ route('alumnos.destroy', $alumno) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar a este alumno?');">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No hay alumnos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Estilos para que la tabla y botones se vean bien --}}
    <style>
        .container { max-width: 900px; margin: 20px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { padding: 8px 12px; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; border: none; cursor: pointer; font-size: 14px; }
        .btn-show { background-color: #17a2b8; } /* Color para el botón Ver */
        .btn-edit { background-color: #ffc107; }
        .btn-danger { background-color: #dc3545; }
        .table-alumnos { width: 100%; border-collapse: collapse; }
        .table-alumnos th, .table-alumnos td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table-alumnos th { background-color: #f2f2f2; }
        .table-alumnos tr:nth-child(even) { background-color: #f9f9f9; }
        .actions form { margin: 0; }
        .actions a, .actions button { margin-right: 5px; }
    </style>
@endsection
