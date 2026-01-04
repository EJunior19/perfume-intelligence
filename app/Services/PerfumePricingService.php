<?php

namespace App\Services;

class PerfumePricingService
{
    // ==========================
    // MÁRGENES SOBRE COSTO
    // ==========================
    const MARGEN_CONTADO = 0.45;
    const MARGEN_1X      = 0.50;
    const MARGEN_2X      = 0.60;
    const MARGEN_3X      = 0.85;

    // Comisión del vendedor
    const COMISION_VENDEDOR = 0.15;

    /**
     * Calcula precios desde costo USD
     * usando márgenes directos sobre costo
     */
    public function calcularDesdeUsd(float $costoUsd, float $tipoCambio): array
    {
        // 1️⃣ Costo real en Gs (redondeado a miles)
        $costoGs = round($costoUsd * $tipoCambio, -3);

        // ==========================
        // PRECIOS BASE (desde costo)
        // ==========================

        // Contado
        $contadoTotal = round($costoGs * (1 + self::MARGEN_CONTADO), -3);

        // 1x (30 días)
        $precio1xTotal = round($costoGs * (1 + self::MARGEN_1X), -3);

        // 2x
        $precio2xTotal = round($costoGs * (1 + self::MARGEN_2X), -3);
        $cuota2x = round(($precio2xTotal / 2), -3);
        $precio2xTotal = $cuota2x * 2;

        // 3x
        $precio3xTotal = round($costoGs * (1 + self::MARGEN_3X), -3);
        $cuota3x = round(($precio3xTotal / 3), -3);
        $precio3xTotal = $cuota3x * 3;

        return [
            'costo_gs' => $costoGs,

            'contado' => $this->detalleVenta($contadoTotal, 1),
            '1x'      => $this->detalleVenta($precio1xTotal, 1),
            '2x'      => $this->detalleVenta($precio2xTotal, 2),
            '3x'      => $this->detalleVenta($precio3xTotal, 3),
        ];
    }

    /**
     * Calcula comisión, neto y cuota
     */
    private function detalleVenta(int $precioTotal, int $cuotas): array
    {
        // Comisión del vendedor (15%)
        $comision = round($precioTotal * self::COMISION_VENDEDOR, -3);

        // Neto empresa
        $netoEmpresa = $precioTotal - $comision;

        // Cuota redondeada
        $cuota = round($precioTotal / $cuotas, -3);

        return [
            'total'        => $precioTotal,
            'cuota'        => $cuota,
            'comision'     => $comision,
            'neto_empresa' => $netoEmpresa,
        ];
    }
}
