<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Clientes - GYM 24</title>
</head>
<body class="bg-light">
    
    @extends('layouts.app')

    @section('content')
    

    <h1 class="display-5 fw-bold text-black mb-4">Consulta de Clientes</h1>

    <div class="mb-3">
        <strong>Estado de cuenta:</strong> 
        @if(auth()->check() && auth()->user()->is_admin == 1)
            <span class="text-success fw-bold">Eres Administrador</span>
        @else
            <span class="text-muted">Eres gerente</span>
        @endif
    </div>

    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('clientes.create') }}" class="text-decoration-none">
            <button class="btn btn-success me-3 shadow-sm"><i class="fa-solid fa-plus me-1"></i> Agregar Cliente</button>
        </a>
        
        <form action="{{ route('cerrar') }}" method="POST">
            @csrf
            <button class="btn btn-danger me-3">Cerrar sesión</button>
        </form>
    </div>

    
    <table class="table table-striped table-hover table-bordered shadow-sm align-middle">
        <thead class="table-dark">
            <tr>
                <th scope="col">Id</th>
                <th scope="col">Nombre</th>
                <th scope="col">Suscripción</th>
                <th scope="col">Último Pago</th>
                <th scope="col">Término</th>
                <th scope="col" class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clientes as $cliente)
                <tr>
                    <td class="fw-bold text-secondary">{{ $cliente->id }}</td>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->tipoSuscripcion }}</td>
                    <td>{{ $cliente->fechaUltimoPago }}</td>
                    <td>{{ $cliente->fechaTermino }}</td>
                    <td class="text-center">
                        
                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-success me-1" title="Actualizar fechas">
                            <i class="fa-solid fa-calendar-plus"></i>
                        </a>

                        @if(auth()->check() && auth()->user()->is_admin)
                            
                            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-warning me-1">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            
                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar el registro de este cliente?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    @endsection

</body>
</html>