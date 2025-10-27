<?php

namespace App\Console\Commands;

use App\Mail\UsersExportMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class ExportUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:export {email : Email адрес для отправки выгрузки}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Выгрузка пользователей в Excel и отправка на email';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email');
        
        // Валидация email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Некорректный email адрес!');
            return Command::FAILURE;
        }
        
        $this->info('Начало выгрузки пользователей...');
        
        try {
            // Создание Excel файла
            $fileName = 'users_export_' . date('Y-m-d_H-i-s') . '.xlsx';
            $filePath = storage_path('app/exports/' . $fileName);
            
            // Создание директории если её нет
            if (!is_dir(storage_path('app/exports'))) {
                mkdir(storage_path('app/exports'), 0755, true);
            }
            
            // Экспорт в Excel
            Excel::store(new UsersExport(), 'exports/' . $fileName);
            
            $this->info('Excel файл создан: ' . $fileName);
            
            // Отправка на email
            Mail::to($email)->send(new UsersExportMail($filePath, $fileName));
            
            $this->info('Выгрузка успешно отправлена на ' . $email);
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Ошибка при выгрузке: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

