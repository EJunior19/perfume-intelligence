@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-3">📦 Lote recomendado de compra (16 perfumes)</h2>

    {{-- FORMULARIO --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <label>Tipo de cambio</label>
            <input name="cambio" value="{{ $tipoCambio }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Costo envío</label>
            <input name="envio" value="{{ $costoEnvio }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">Generar lote</button>
        </div>
    </form>

    {{-- RESUMEN --}}
    <div class="alert alert-success">
        <strong>Gasto total:</strong> {{ number_format($totales['gasto_total'],0) }} Gs<br>
        <strong>Ingreso esperado (3x):</strong> {{ number_format($totales['ingreso'],0) }} Gs<br>
        <strong>Comisiones vendedores:</strong> {{ number_format($totales['comisiones'],0) }} Gs<br>
        <strong>Ganancia neta:</strong>
        <span class="fw-bold text-success">
            {{ number_format($totales['ganancia_neta'],0) }} Gs
        </span>
    </div>

    {{-- TABLA DEL LOTE --}}
    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light">
        <tr>
            <th>Código</th>
            <th>Producto</th>
            <th>ML</th>
            <th>Costo (Gs)</th>
            <th>Contado</th>
            <th>1x (30d)</th>
            <th>2x</th>
            <th>3x</th>
        </tr>
        </thead>

        <tbody>
        @foreach($lote as $p)
            <tr>
                <td>{{ $p['codigo'] }}</td>
                <td>{{ $p['nombre'] }}</td>
                <td>{{ $p['size_ml'] }}</td>

                <td>{{ number_format($p['costo_gs'],0) }}</td>

                {{-- CONTADO --}}
                <td>
                    {{ number_format($p['precios']['contado']['total'],0) }}
                </td>

                {{-- 1X --}}
                <td>
                    {{ number_format($p['precios']['1x']['total'],0) }}
                </td>

                {{-- 2X --}}
                <td>
                    2 × {{ number_format($p['precios']['2x']['cuota'],0) }}
                </td>

                {{-- 3X --}}
                <td class="fw-bold">
                    3 × {{ number_format($p['precios']['3x']['cuota'],0) }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@endsection
