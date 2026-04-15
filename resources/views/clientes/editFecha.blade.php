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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="display-6 fw-bold text-dark mb-4 border-bottom pb-2">
                    <i class="fa-solid fa-calendar-check text-success me-2"></i>Actualizar Vigencia: 
                    <span class="text-secondary">{{ $cliente->nombre }}</span>
                </h1>

                <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="shadow p-4 bg-white rounded border">
                    @csrf
                    @method('PUT')

                    {{-- CAMPO OCULTO: Tu controlador pide fechaRegistro como obligatorio --}}
                    <input type="hidden" name="fechaRegistro" value="{{ $cliente->fechaRegistro }}">

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted text-uppercase small">Nombre del Cliente</label>
                            {{-- readonly para que no lo muevan --}}
                            <input type="text" name="nombre" value="{{ $cliente->nombre }}" class="form-control bg-light" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted text-uppercase small">Suscripción Actual</label>
                            {{-- readonly para que no lo muevan --}}
                            <input type="text" name="tipoSuscripcion" value="{{ $cliente->tipoSuscripcion }}" class="form-control bg-light" readonly>
                        </div>
                    </div>

                    <hr>

                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-success">
                                <i class="fa-solid fa-money-bill-wave me-1"></i> Fecha de Pago (Hoy)
                            </label>
                            {{-- Ponemos la fecha de hoy por defecto --}}
                            <input required type="date" name="fechaUltimoPago" value="{{ date('Y-m-d') }}" class="form-control form-control-lg border-success">
                            <div class="form-text">Registra cuándo pagó.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">
                                <i class="fa-solid fa-calendar-day me-1"></i> Nueva Fecha de Vencimiento
                            </label>
                            {{-- Aquí es donde tú eliges cuándo termina --}}
                            <input required type="date" name="fechaTermino" value="{{ $cliente->fechaTermino }}" class="form-control form-control-lg border-primary">
                            <div class="form-text text-primary">Selecciona el día que vence su plan.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fa-solid fa-xmark me-2"></i>Cancelar
                        </a>
                        
                        <button type="submit" class="btn btn-success btn-lg px-5 shadow">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Guardar Nueva Fecha
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection
</body>
</html>