<?php
/**
 * Regras de cobrança do estacionamento.
 *
 *  - Até 20 minutos ............... isento
 *  - Até 3 horas .................. R$ 10,00
 *  - Acima de 3 horas ............. R$ 10,00 + R$ 2,00 por hora adicional iniciada
 *  - A partir de 24 horas ......... somente diárias de R$ 80,00, uma por dia
 *                                   iniciado. A partir daí a tarifa por hora
 *                                   não entra mais na conta.
 */

const TARIFA_TOLERANCIA_MIN   = 20;     // minutos de cortesia
const TARIFA_PERIODO_BASE_MIN = 180;    // 3 horas cobertas pelo valor base
const TARIFA_VALOR_BASE       = 10.00;
const TARIFA_HORA_ADICIONAL   = 2.00;
const TARIFA_DIARIA           = 80.00;
const TARIFA_DIARIA_MIN       = 1440;   // 24 horas

/**
 * Minutos de permanência entre a entrada e a saída (nunca negativo).
 */
function calcular_permanencia_minutos(string $dt_entrada, string $dt_saida): int
{
    $entrada = new DateTimeImmutable($dt_entrada);
    $saida   = new DateTimeImmutable($dt_saida);

    $minutos = (int) floor(($saida->getTimestamp() - $entrada->getTimestamp()) / 60);

    return max($minutos, 0);
}

/**
 * Valor a pagar, em reais, para uma permanência de N minutos.
 */
function calcular_valor_estacionamento(int $minutos): float
{
    if ($minutos <= TARIFA_TOLERANCIA_MIN) {
        return 0.00;
    }

    $diarias  = intdiv($minutos, TARIFA_DIARIA_MIN);
    $restante = $minutos % TARIFA_DIARIA_MIN;

    // Completou 24 horas: cobra só diárias, a tarifa por hora sai da conta.
    if ($diarias > 0) {
        if ($restante > TARIFA_TOLERANCIA_MIN) {
            $diarias++;
        }

        return round($diarias * TARIFA_DIARIA, 2);
    }

    $valor = TARIFA_VALOR_BASE;

    if ($restante > TARIFA_PERIODO_BASE_MIN) {
        $horas_extras = (int) ceil(($restante - TARIFA_PERIODO_BASE_MIN) / 60);
        $valor += $horas_extras * TARIFA_HORA_ADICIONAL;
    }

    // Menos de 24 horas nunca custa mais do que uma diária.
    return round(min($valor, TARIFA_DIARIA), 2);
}

/**
 * Permanência em formato legível: "3 dias 4h 15min".
 */
function formatar_permanencia(int $minutos): string
{
    $dias  = intdiv($minutos, 1440);
    $horas = intdiv($minutos % 1440, 60);
    $mins  = $minutos % 60;

    $partes = [];

    if ($dias > 0) {
        $partes[] = $dias . ($dias === 1 ? ' dia' : ' dias');
    }
    if ($horas > 0) {
        $partes[] = $horas . 'h';
    }
    if ($mins > 0 || empty($partes)) {
        $partes[] = $mins . 'min';
    }

    return implode(' ', $partes);
}
