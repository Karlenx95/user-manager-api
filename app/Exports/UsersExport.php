<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

class UsersExport implements FromCollection, WithHeadings, WithStyles, WithEvents
{
    /**
     * Получить коллекцию данных для экспорта
     */
    public function collection()
    {
        return User::query()
            ->orderBy('id')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'last_login_at' => $user->last_login_at 
                        ? $user->last_login_at->format('Y-m-d H:i:s') 
                        : 'Не входил',
                ];
            });
    }

    /**
     * Заголовки таблицы
     */
    public function headings(): array
    {
        return [
            'ID',
            'ФИО',
            'E-mail',
            'Дата последнего входа',
        ];
    }

    /**
     * Стили для таблицы
     */
    public function styles(Worksheet $sheet)
    {
        // Жирный шрифт для заголовков
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        
        return [];
    }

    /**
     * События после создания листа
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                
                // Добавляем рамки ко всем ячейкам
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
                
                // Автоширина для всех колонок
                foreach(range('A', $highestColumn) as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }
                
                // Добавляем гиперссылки на email
                for ($row = 2; $row <= $highestRow; $row++) {
                    $email = $sheet->getCell('C' . $row)->getValue();
                    if ($email && $email !== 'Не входил') {
                        $sheet->getCell('C' . $row)
                            ->getHyperlink()
                            ->setUrl('mailto:' . $email);
                        
                        // Делаем email синим и подчеркнутым
                        $sheet->getStyle('C' . $row)
                            ->getFont()
                            ->setUnderline(true)
                            ->getColor()
                            ->setARGB('FF0000FF');
                    }
                }
            },
        ];
    }
}

