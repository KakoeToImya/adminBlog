<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PostExport implements FromCollection, WithHeadings, WithEvents, WithColumnFormatting, WithMapping
{


    public string $userName;
    public Carbon $date;
    public Collection $posts;
    public function __construct(string $userName, Carbon $date, Collection $posts){
        $this->userName= $userName;
        $this->date = $date;
        $this->posts = $posts;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->posts;
    }

    public function map($row): array{
        $published= null;
        $created= null;
        $updated= null;
        $deleted= null;
        if($row->published_at){
            $published=Date::dateTimeToExcel($row->published_at);
        }
        if ($row->created_at) {
            $created=Date::dateTimeToExcel($row->created_at);
        }
        if ($row->updated_at) {
            $updated=Date::dateTimeToExcel($row->updated_at);
        }
        if ($row->deleted_at) {
            $deleted=Date::dateTimeToExcel($row->deleted_at);
        }

        return [
            $row->id,
            $row->user_id,
            $row->title,
            $row->excerpt,
            $row->content,
            $row->image,
            $row->author_name,
            $published,
            $created,
            $updated,
            $deleted,
            $row->category_id,
        ];
    }
    public function headings(): array{
        return [
            ['отчет по постам'],
            ['ID','user_ID','Название','описани','контент','картинка','имя автора','опубликовано в','создано в','обновлено в','удалено в','category_ID'],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {

                $delegate = $event->sheet->getDelegate();
                $headerRange1 = 'A1:' . $delegate->getHighestColumn() . '1';
                $headerRange2 = 'A2:' . $delegate->getHighestColumn() . '2';
                $footerNameRow = $delegate->getHighestRow() + 2;
                $footerDateRow = $delegate->getHighestRow() + 3;
                $footerNameRange = 'A'.$footerNameRow.':C'.$footerNameRow;
                $footerDateRange = 'A'.$footerDateRow.':C'.$footerDateRow;

                $contentRange = 'A2:'. $delegate->getHighestColumn().$delegate->getHighestRow();

                $delegate->getColumnDimension('A')->setWidth(3);
                $delegate->getColumnDimension('B')->setWidth(7);
                $delegate->getColumnDimension('C')->setWidth(20);
                $delegate->getColumnDimension('D')->setWidth(30);
                $delegate->getColumnDimension('E')->setWidth(70);
                $delegate->getColumnDimension('F')->setWidth(10);
                $delegate->getColumnDimension('G')->setWidth(15);
                $delegate->getColumnDimension('H')->setWidth(15);
                $delegate->getColumnDimension('I')->setWidth(15);
                $delegate->getColumnDimension('J')->setWidth(15);
                $delegate->getColumnDimension('K')->setWidth(15);
                $delegate->getColumnDimension('L')->setWidth(7);


                $delegate->setCellValue('A'.$footerNameRow,'сгенерировано: '. $this->userName);
                $delegate->setCellValue('A'.$footerDateRow,'дата: '.$this->date->format('d.m.Y H:i'));
                $delegate->mergeCells($footerNameRange);
                $delegate->mergeCells($footerDateRange);


                $headerStyles = [
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D3D3D3'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'wrapText' => true,
                    ],
                ];

                $footerStyles = [
                    'fill'=>[
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb'=>'00FF00']
                    ]
                ];

                $styleContent = [
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true
                    ]
                ];


                $delegate->getStyle($headerRange1)->applyFromArray($headerStyles);
                $delegate->getStyle($headerRange2)->applyFromArray($headerStyles);
                $delegate->getStyle($footerNameRange)->applyFromArray($footerStyles);
                $delegate->getStyle($footerDateRange)->applyFromArray($footerStyles);
                $delegate->mergeCells($headerRange1);
                $delegate->getStyle($contentRange)->applyFromArray($styleContent);


            },
        ];
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'I' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'J' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'K' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
