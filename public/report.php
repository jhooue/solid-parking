<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Jhonatan\CleancodeSolidParking\Application\Services\GenerateReportService;
use Jhonatan\CleancodeSolidParking\Domain\Repositories\ParkingSessionRepositoryInterface;
use Jhonatan\CleancodeSolidParking\Infrastructure\Persistence\SQLiteConnection;
use Jhonatan\CleancodeSolidParking\Infrastructure\Persistence\SQLiteParkingSessionRepository;

$pdo = SQLiteConnection::create();
/** @var ParkingSessionRepositoryInterface $repository */
$repository = new SQLiteParkingSessionRepository($pdo);
$service    = new GenerateReportService($repository);

$report = $service->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 via CDN (caso queira usar no futuro) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">
    <div class="max-w-3xl w-full bg-white shadow-lg rounded-xl p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-semibold text-slate-800">
                Relatório de uso e faturamento
            </h1>
            <a href="index.php"
               class="text-sm text-slate-500 hover:text-slate-700 underline">
                Voltar
            </a>
        </div>

        <?php if (empty($report)): ?>
            <p class="text-slate-600">
                Nenhuma sessão encerrada encontrada.
            </p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-slate-200 rounded-lg overflow-hidden">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                Tipo de veículo
                            </th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                Quantidade
                            </th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                Faturamento (R$)
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php foreach ($report as $type => $data): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2 text-sm text-slate-700">
                                    <?php echo htmlspecialchars($type, ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="px-4 py-2 text-sm text-right text-slate-700">
                                    <?php echo (int) $data['count']; ?>
                                </td>
                                <td class="px-4 py-2 text-sm text-right text-slate-700">
                                    <?php echo number_format((float) $data['amount'], 2, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
