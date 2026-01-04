<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\PerfumePricingService;

class PerfumeDecisionController extends Controller
{
    public function index(Request $request, PerfumePricingService $pricing)
    {
        Log::info('=== PERFUMES /decision INICIO ===');

        // ==========================
        // Parámetros
        // ==========================
        $tipoCambio = (float) $request->query('cambio', 7300);
        $costoEnvio = (int) $request->query('envio', 0);
        $reset      = (bool) $request->query('reset', false);

        if ($reset) {
            session()->forget('perfumes_usados');
        }

        $usados = session()->get('perfumes_usados', []);

        // ==========================
        // Archivo
        // ==========================
        $path = storage_path('app/perfumes.tsv');
        if (!file_exists($path)) {
            abort(500, 'Archivo perfumes.tsv no encontrado');
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $candidatos = [];

        foreach ($lines as $line) {

            $cols = array_map('trim', explode("\t", $line));
            if (count($cols) < 13) continue;

            // ==========================
            // Mapeo por posición REAL
            // ==========================
            $codigo      = $cols[1] ?? '';
            $descripcion = $cols[2] ?? '';
            $vendidos    = (int) str_replace(',', '', $cols[3] ?? 0);
            $costoUsd    = (float) str_replace(',', '.', $cols[9] ?? 0);
            $existencia  = (int) str_replace(',', '', $cols[11] ?? 0);

            // ==========================
            // Validaciones de negocio
            // ==========================
            if ($codigo === '' || $costoUsd <= 0) continue;
            if ($existencia < 20) continue;               // 🔴 stock mínimo
            if (in_array($codigo, $usados)) continue;    // 🔒 no repetir

            $precios = $pricing->calcularDesdeUsd($costoUsd, $tipoCambio);

            // ❌ descartar perfumes caros
            if ($precios['3x']['total'] > 300000) continue;

            $candidatos[] = [
                'codigo'     => $codigo,
                'nombre'     => $descripcion,
                'size_ml'    => $this->extraerMl($descripcion),
                'vendido'    => $vendidos,
                'existencia' => $existencia,
                'costo_gs'   => $precios['costo_gs'],
                'precios'    => $precios,
            ];
        }

        // ==========================
        // Ordenar por rotación
        // ==========================
        usort($candidatos, fn ($a, $b) => $b['vendido'] <=> $a['vendido']);

        // ==========================
        // Armar lote
        // ==========================
        $lote = $this->armarLote($candidatos);

        // Guardar perfumes usados
        session()->put(
            'perfumes_usados',
            array_merge($usados, array_column($lote, 'codigo'))
        );

        // ==========================
        // Totales
        // ==========================
        $totales = $this->calcularTotalesLote($lote, $costoEnvio);

        Log::info('Lote generado', [
            'items'    => count($lote),
            'ganancia' => $totales['ganancia_neta']
        ]);

        return view('perfumes.decision', compact(
            'lote',
            'totales',
            'tipoCambio',
            'costoEnvio'
        ));
    }

    /**
     * Lote balanceado:
     * 8 perfumes ~100ml
     * 4 perfumes ~50ml
     * 4 perfumes otros tamaños
     */
    private function armarLote(array $perfumes): array
    {
        $p100 = [];
        $p50  = [];
        $otros = [];

        foreach ($perfumes as $p) {
            if ($p['size_ml'] >= 90 && $p['size_ml'] <= 110) {
                $p100[] = $p;
            } elseif ($p['size_ml'] >= 45 && $p['size_ml'] <= 55) {
                $p50[] = $p;
            } else {
                $otros[] = $p;
            }
        }

        $sort = fn (&$a) =>
            usort($a, fn ($x, $y) => $y['vendido'] <=> $x['vendido']);

        $sort($p100);
        $sort($p50);
        $sort($otros);

        return array_slice(array_merge(
            array_slice($p100, 0, 8),
            array_slice($p50, 0, 4),
            array_slice($otros, 0, 4)
        ), 0, 16);
    }

    /**
     * Totales del lote
     */
    private function calcularTotalesLote(array $lote, int $envio): array
    {
        $gasto = 0;
        $ingreso = 0;
        $comisiones = 0;

        foreach ($lote as $p) {
            $gasto += $p['costo_gs'];
            $ingreso += $p['precios']['3x']['total'];
            $comisiones += $p['precios']['3x']['comision'];
        }

        return [
            'gasto_productos' => $gasto,
            'costo_envio'     => $envio,
            'gasto_total'     => $gasto + $envio,
            'ingreso'         => $ingreso,
            'comisiones'      => $comisiones,
            'ganancia_neta'   => $ingreso - $comisiones - $gasto - $envio,
        ];
    }

    /**
     * Extrae ML desde la descripción
     */
    private function extraerMl(string $texto): int
    {
        return preg_match('/(\d+)\s*ML/i', $texto, $m)
            ? (int) $m[1]
            : 0;
    }
}
