<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Cliente - GYM 24</title>
</head>
<body class="bg-light">
    
    @extends('layouts.app')

    @section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-5 fw-bold text-black mb-0">Registrar Cliente</h1>
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Volver a la lista
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Datos del Nuevo Socio</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('clientes.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold text-secondary">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control bg-light" id="nombre" value="{{ old('nombre') }}"  required>
                        </div>

                        <div class="mb-3">
                            <label for="tipoSuscripcion" class="form-label fw-bold text-secondary">Tipo de Suscripción</label>
                            <select name="tipoSuscripcion" class="form-select bg-light" id="tipoSuscripcion" required>
                                <option value="" selected disabled>Selecciona un plan...</option>
                                <option value="Semanal">Semanal</option>
                                <option value="Mensual">Mensual</option>
                                <option value="Anual">Anual</option>
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="fechaUltimoPago" class="form-label fw-bold text-secondary">Fecha de Último Pago</label>
                                <input type="date" name="fechaUltimoPago" class="form-control bg-light" id="fechaUltimoPago" required>
                            </div>
                            <div class="col-md-6">
                                <label for="fechaTermino" class="form-label fw-bold text-secondary">Fecha de Término</label>
                                <input type="date" name="fechaTermino" class="form-control bg-light" id="fechaTermino" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="reset" class="btn btn-outline-danger me-2">
                                <i class="fa-solid fa-eraser me-1"></i> Limpiar
                            </button>
                            <button type="submit" class="btn btn-success px-4 shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Cliente
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection

</body>
</html>