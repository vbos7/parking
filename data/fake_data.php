<?php
/**
 * Dados de demonstração para visualização do front-end.
 *
 * Ao conectar o banco de dados, substitua cada bloco abaixo
 * pela consulta correspondente, mantendo a mesma estrutura de array.
 *
 * Exemplo de substituição com PDO:
 *   require_once('../conn.php');
 *   $veiculos_estacionados = $pdo->query("SELECT ...")->fetchAll(PDO::FETCH_ASSOC);
 */

// ---------------------------------------------------------------------------
// ESTATÍSTICAS DO DASHBOARD
// Substituir por: SELECT COUNT(*), SUM(valor) FROM registros WHERE DATE(dt_entrada) = CURDATE()
// ---------------------------------------------------------------------------
$stats_dashboard = [
    'total_hoje'        => 12,
    'no_estacionamento' => 7,
    'saidas_hoje'       => 5,
    'faturamento_hoje'  => 'R$ 145,00',
];

// ---------------------------------------------------------------------------
// VEÍCULOS ATUALMENTE NO ESTACIONAMENTO
// Substituir por: SELECT * FROM veiculos WHERE dt_saida IS NULL ORDER BY dt_entrada DESC
// ---------------------------------------------------------------------------
$veiculos_estacionados = [
    [
        'id'         => 1,
        'placa'      => 'ABC-1D23',
        'modelo'     => 'VW Gol',
        'cor'        => 'Preto',
        'cor_hex'    => '#343a40',
        'icon_hex'   => '#343a40',
        'tempo'      => '2h 30min',
        'dt_entrada' => '27/05/2026 10:00',
    ],
    [
        'id'         => 2,
        'placa'      => 'DEF-5E67',
        'modelo'     => 'Honda Civic',
        'cor'        => 'Prata',
        'cor_hex'    => '#adb5bd',
        'icon_hex'   => '#adb5bd',
        'tempo'      => '1h 15min',
        'dt_entrada' => '27/05/2026 11:15',
    ],
    [
        'id'         => 3,
        'placa'      => 'GHI-9F01',
        'modelo'     => 'Toyota Corolla',
        'cor'        => 'Branco',
        'cor_hex'    => '#dee2e6',
        'icon_hex'   => '#6c757d',
        'tempo'      => '3h 45min',
        'dt_entrada' => '27/05/2026 08:45',
    ],
    [
        'id'         => 4,
        'placa'      => 'JKL-3G45',
        'modelo'     => 'Fiat Uno',
        'cor'        => 'Vermelho',
        'cor_hex'    => '#dc3545',
        'icon_hex'   => '#dc3545',
        'tempo'      => '45min',
        'dt_entrada' => '27/05/2026 11:45',
    ],
    [
        'id'         => 5,
        'placa'      => 'MNO-7H89',
        'modelo'     => 'Renault Sandero',
        'cor'        => 'Azul',
        'cor_hex'    => '#0d6efd',
        'icon_hex'   => '#0d6efd',
        'tempo'      => '2h 00min',
        'dt_entrada' => '27/05/2026 10:30',
    ],
    [
        'id'         => 6,
        'placa'      => 'PQR-1I22',
        'modelo'     => 'Hyundai HB20',
        'cor'        => 'Cinza',
        'cor_hex'    => '#6c757d',
        'icon_hex'   => '#6c757d',
        'tempo'      => '30min',
        'dt_entrada' => '27/05/2026 12:00',
    ],
    [
        'id'         => 7,
        'placa'      => 'STU-3J44',
        'modelo'     => 'Ford Ka',
        'cor'        => 'Laranja',
        'cor_hex'    => '#fd7e14',
        'icon_hex'   => '#fd7e14',
        'tempo'      => '4h 10min',
        'dt_entrada' => '27/05/2026 08:20',
    ],
];

// ---------------------------------------------------------------------------
// USUÁRIOS DO SISTEMA
// Substituir por: SELECT * FROM usuarios ORDER BY nome ASC
// ---------------------------------------------------------------------------
$usuarios = [
    [
        'id'      => 1,
        'nome'    => 'Carlos Alberto Silva',
        'email'   => 'carlos.silva@senac.br',
        'usuario' => 'carlos.silva',
        'perfil'  => 'admin',
        'ativo'   => true,
    ],
    [
        'id'      => 2,
        'nome'    => 'Maria Fernanda Costa',
        'email'   => 'maria.costa@senac.br',
        'usuario' => 'maria.costa',
        'perfil'  => 'operador',
        'ativo'   => true,
    ],
    [
        'id'      => 3,
        'nome'    => 'João Paulo Souza',
        'email'   => 'joao.souza@senac.br',
        'usuario' => 'joao.souza',
        'perfil'  => 'operador',
        'ativo'   => true,
    ],
    [
        'id'      => 4,
        'nome'    => 'Ana Lima Santos',
        'email'   => 'ana.santos@senac.br',
        'usuario' => 'ana.santos',
        'perfil'  => 'visualizador',
        'ativo'   => true,
    ],
    [
        'id'      => 5,
        'nome'    => 'Roberto Martins',
        'email'   => 'roberto.martins@senac.br',
        'usuario' => 'roberto.martins',
        'perfil'  => 'operador',
        'ativo'   => false,
    ],
];
