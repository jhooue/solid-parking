<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Jhonatan\CleancodeSolidParking\Application\Services\RegisterEntryService;
use Jhonatan\CleancodeSolidParking\Domain\Repositories\ParkingSessionRepositoryInterface;
use Jhonatan\CleancodeSolidParking\Infrastructure\Persistence\SQLiteConnection;
use Jhonatan\CleancodeSolidParking\Infrastructure\Persistence\SQLiteParkingSessionRepository;

$pdo = SQLiteConnection::create();
/** @var ParkingSessionRepositoryInterface $repository */
$repository = new SQLiteParkingSessionRepository($pdo);
$service = new RegisterEntryService($repository);

$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plate = $_POST['plate'] ?? '';
    $type  = $_POST['type'] ?? '';

    try {
        $plate = trim(strtoupper($plate));

        if ($plate === '' || $type === '') {
            throw new InvalidArgumentException('Placa e tipo são obrigatórios.');
        }

        $service->execute($plate, $type);
        $message = 'Entrada registrada com sucesso.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registrar entrada</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">
    <div class="max-w-md w-full bg-white shadow-lg rounded-xl p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-semibold text-slate-800">
                Registrar entrada
            </h1>
            <a href="index.php"
               class="text-sm text-slate-500 hover:text-slate-700 underline">
                Voltar
            </a>
        </div>

        <form method="post" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Placa
                </label>
                <input
                    type="text"
                    name="plate"
                    required
                    class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    placeholder="ABC1234"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Tipo de veículo
                </label>
                <select
                    name="type"
                    required
                    class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
                    <option value="">Selecione</option>
                    <option value="car">Carro</option>
                    <option value="motorcycle">Moto</option>
                    <option value="truck">Caminhão</option>
                </select>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition"
            >
                Registrar entrada
            </button>
        </form>
    </div>

    <?php if ($message): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sucesso',
                text: '<?php echo addslashes($message); ?>'
            });
        </script>
    <?php endif; ?>

    <?php if ($error): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: '<?php echo addslashes($error); ?>'
            });
        </script>
    <?php endif; ?>
</body>
</html>
