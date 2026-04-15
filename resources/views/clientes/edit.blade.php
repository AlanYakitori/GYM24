<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="container py-4">
        <h1 class="display-6 fw-bold text-dark mb-4 border-bottom pb-2">
            <i class="fa-solid fa-user-pen text-warning me-2"></i>Editar Cliente: 
            <span class="text-secondary">{{ $cliente->nombre }}</span>
        </h1>

        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="shadow-sm p-4 bg-white rounded border">
            
            @csrf
            @method('PUT')

            <input type="hidden" name="fechaRegistro" value="{{ $cliente->fechaRegistro }}">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nombre del Cliente</label>
                    <input required type="text" name="nombre" value="{{ $cliente->nombre }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tipo de Suscripción</label>
                    <select name="tipoSuscripcion" class="form-select" required>
                        <option value="Semanal">Semanal</option>
                        <option value="Mensual">Mensual</option>
                        <option value="Anual">Anual</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Fecha Último Pago</label>
                    <input required type="date" name="fechaUltimoPago" value="{{ $cliente->fechaUltimoPago }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Fecha de Término</label>
                    <input required type="date" name="fechaTermino" value="{{ $cliente->fechaTermino }}" class="form-control">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary px-5 shadow">Actualizar Registro</button>
            </div>
        </form>
    </div>
    @endsection
</body>
</html>