<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class SisfoSetup extends BaseCommand
{
    protected $group       = 'Sisfo';
    protected $name        = 'sisfo:setup';
    protected $description = 'Membuat database db_sisfo_akademik, seluruh tabel, dan data awal.';

    public function run(array $params)
    {
        $sqlPath = ROOTPATH . 'database' . DIRECTORY_SEPARATOR . 'db_sisfo_akademik.sql';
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
            return;
        }

        $sql = file_get_contents($sqlPath);
        if ($sql === false || ! $mysqli->multi_query($sql)) {
            CLI::error('Gagal menjalankan script SQL: ' . $mysqli->error);
            $mysqli->close();
            return;
        }

        do {
            if ($res = $mysqli->store_result()) {
                $res->free();
            }
            if ($mysqli->errno) {
                CLI::error('Error SQL: ' . $mysqli->error);
                $mysqli->close();
                return;
            }
        } while ($mysqli->more_results() && $mysqli->next_result());

        $mysqli->close();
        CLI::write('Database db_sisfo_akademik berhasil disiapkan! Jalankan "php spark serve".', 'green');
    }
}
