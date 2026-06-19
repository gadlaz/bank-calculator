<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'backup:db';

    protected $description = 'Создать резервную копию базы данных в storage/app/backups';

    public function handle(): int
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);
        $stamp = now()->format('Y-m-d_His');

        if ($connection === 'sqlite') {
            $source = $config['database'];
            if (! File::exists($source)) {
                $this->error('Файл базы SQLite не найден: ' . $source);
                return self::FAILURE;
            }
            $target = "{$dir}/backup_{$stamp}.sqlite";
            File::copy($source, $target);
            $this->info('Резервная копия создана: ' . $target);
            return self::SUCCESS;
        }

        if ($connection === 'mysql') {
            $target = "{$dir}/backup_{$stamp}.sql";
            $process = new Process([
                'mysqldump',
                '--host=' . $config['host'],
                '--port=' . $config['port'],
                '--user=' . $config['username'],
                '--password=' . $config['password'],
                $config['database'],
            ]);
            $process->setTimeout(300);

            $out = fopen($target, 'w');
            $process->run(function ($type, $buffer) use ($out) {
                if ($type === Process::OUT) {
                    fwrite($out, $buffer);
                }
            });
            fclose($out);

            if (! $process->isSuccessful()) {
                $this->error('Ошибка mysqldump: ' . trim($process->getErrorOutput()));
                $this->line('Убедитесь, что mysqldump доступен в PATH (в Laragon он есть).');
                return self::FAILURE;
            }

            $this->info('Резервная копия создана: ' . $target);
            return self::SUCCESS;
        }

        $this->error('Резервное копирование для драйвера «' . $connection . '» не поддерживается.');
        return self::FAILURE;
    }
}
