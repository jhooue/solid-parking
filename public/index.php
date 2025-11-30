<?php

declare(strict_types=1);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estacionamento - Início</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">
    <div class="max-w-lg w-full bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6 text-center">
            Estacionamento Inteligente
        </h1>

        <p class="text-slate-600 mb-6 text-center">
            Selecione uma opção para gerenciar o estacionamento.
        </p>

        <div class="flex flex-col gap-3">
            <a href="entry.php"
               class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700 transition">
                Registrar entrada
            </a>

            <a href="exit.php"
               class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Registrar saída
            </a>

            <a href="report.php"
               class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-slate-700 text-white font-medium hover:bg-slate-800 transition">
                Relatório
            </a>
        </div>
    </div>
</body>
</html>
