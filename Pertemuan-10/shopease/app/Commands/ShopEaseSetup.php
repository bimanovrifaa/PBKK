<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ShopEaseSetup extends BaseCommand
{
    protected $group       = 'ShopEase';
    protected $name        = 'shopease:setup';
    protected $description = 'Membuat database db_shopease, seluruh tabel, dan data demo dari database/db_shopease.sql.';

    public function run(array $params)
    {
        $sqlPath = ROOTPATH . 'database' . DIRECTORY_SEPARATOR . 'db_shopease.sql';
        if (! is_file($sqlPath)) {
            CLI::error('File SQL tidak ditemukan: ' . $sqlPath);
            return;
        }

        $host = (string) (env('database.default.hostname') ?: '127.0.0.1');
        $user = (string) (env('database.default.username') ?: 'root');
        $pass = (string) (env('database.default.password') ?? '');
        $port = (int) (env('database.default.port') ?: 3306);

        CLI::write("Menghubungkan ke MySQL ({$host}:{$port}) sebagai '{$user}'...", 'yellow');

        mysqli_report(MYSQLI_REPORT_OFF);
        $mysqli = @new \mysqli($host, $user, $pass, '', $port);

        if ($mysqli->connect_errno) {
            CLI::error('Gagal terhubung ke MySQL: ' . $mysqli->connect_error);
            CLI::write('Pastikan MySQL berjalan dan kredensial di file .env sudah sesuai.', 'light_gray');
            return;
        }

        $sql = file_get_contents($sqlPath);
        if ($sql === false) {
            CLI::error('Gagal membaca file database/db_shopease.sql.');
            $mysqli->close();
            return;
        }

        if (! $mysqli->multi_query($sql)) {
            CLI::error('Gagal menjalankan script SQL: ' . $mysqli->error);
            $mysqli->close();
            return;
        }

        do {
            if ($result = $mysqli->store_result()) {
                $result->free();
            }
            if ($mysqli->errno) {
                CLI::error('Error SQL: ' . $mysqli->error);
                $mysqli->close();
                return;
            }
        } while ($mysqli->more_results() && $mysqli->next_result());

        $mysqli->close();

        CLI::write('Database db_shopease, 10 tabel, dan data demo berhasil disiapkan.', 'green');
        CLI::write('Jalankan "php spark serve" lalu buka http://localhost:8080', 'cyan');
    }
}
