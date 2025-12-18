<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Sheet;
use Tests\TestCase;
use App\Exports\PostExport;
use App\Models\Post;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Events\AfterSheet;
use Mockery as m;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

uses(RefreshDatabase::class);
//test('конструктор сохраняет данные', function () {
//
//    $userName = 'пользователь';
//    $date = Carbon::now();
//
//    $export = new PostExport($userName, $date);
//    expect($export->userName)->toBeString()->toBe($userName);
//    expect($export->date)->toBeObject()->toBe($date);
//
//});
//
//test('метод headings', function (){
//    $userName = 'пользователь';
//    $date = Carbon::now();
//
//    $export = new PostExport($userName, $date);
//    expect($export->headings())
//        ->toBeArray()
//        ->toHaveCount(2)
//        ->toEqual(
//            [
//                ['отчет по постам'],
//                ['ID','user_ID','Название','описани','контент','картинка','имя автора','опубликовано в','создано в','обновлено в','удалено в','category_ID'],
//            ]
//        );
//
//});
//
//test('метод columnFormats', function (){
//    $userName = 'пользователь';
//    $date = Carbon::now();
//
//    $export = new PostExport($userName, $date);
//    $format = NumberFormat::FORMAT_DATE_DDMMYYYY;
//
//    expect($export->columnFormats())->toHaveKey('H')->and($export->columnFormats()['H'])->toBe($format);
//    expect($export->columnFormats())->toHaveKey('I')->and($export->columnFormats()['I'])->toBe($format);
//    expect($export->columnFormats())->toHaveKey('J')->and($export->columnFormats()['J'])->toBe($format);
//    expect($export->columnFormats())->toHaveKey('K')->and($export->columnFormats()['K'])->toBe($format);
//
//});
//
//test('метод map', function () {
//
//    $userName = 'пользователь';
//    $date = Carbon::now();
//
//    $export = new PostExport($userName, $date);
//    $post = Post::factory()->create([
//        'title' => 'Тестовый пост',
//        'content' => 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
//        'published_at' => Carbon::now(),
//        'created_at' => Carbon::now(),
//        'updated_at' => null,
//        'deleted_at' => null,
//        'author_name' => 'Автор',
//    ]);
//
//    $mapped = $export->map($post);
//
//    expect($mapped)->toContain('Тестовый пост');
//    expect($mapped)->toContain('aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa');
//    expect($mapped)->toContain('Автор');
//
//    $createdAt = Date::dateTimeToExcel($post->created_at);
//    expect($mapped)->toContain($createdAt);
//    expect($mapped)->toContain(null);
//
//});
//
//test('метод collection', function () {
//    $userName = 'пользователь';
//    $date = Carbon::now();
//
//    $export = new PostExport($userName, $date);
//    expect($export->collection())->toHaveCount(Post::count());
//});

beforeEach(function () {
    $this->userName = 'пользователь';
    $this->date = Carbon::now();
    $this->export = new PostExport($this->userName, $this->date, collect([]));
});

describe('PostExport', function() {

   it('конструктор сохраняет данные и коллекцию', function (){
       $collection = collect([]);
       $export = new PostExport($this->userName, $this->date, $collection);

       expect($export->userName)->toBe($this->userName);
       expect($export->date)->toBe($this->date);
       expect($export->collection())->toBe($collection);
//       dump($export);

   });

   it('метод collection возвращает переданные данные', function (){
       $post1 =  Post::factory()->create([
            'title' => 'Тестовый пост',
            'content' => 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
            'published_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => null,
            'deleted_at' => null,
            'author_name' => 'Автор',
       ]);
       $post2 =  Post::factory()->create([
           'title' => 'Тестовый пост2',
           'content' => 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa2',
           'published_at' => Carbon::parse('2020-01-01 11:09'),
           'created_at' => Carbon::now(),
           'updated_at' => Carbon::parse('2020-01-01 12:09'),
           'deleted_at' => Carbon::parse('2020-01-01 13:09'),
           'author_name' => 'Автор2',
       ]);

       $collection = collect([$post1,$post2]);
//       dump($collection);
       $export = new PostExport($this->userName, $this->date, $collection);
//       dump($export->collection());
       expect($export->collection())->toHaveCount(2);
       expect($export->collection())->toBe($collection);
   });

    it('метод headings возвращает правильную структуру и заголовки', function (){
        $export = new PostExport($this->userName, $this->date, collect());
        expect($export->headings())
            ->toBeArray()
            ->toHaveCount(2)
            ->toEqual(
                [
                    ['отчет по постам'],
                    ['ID','user_ID','Название','описани','контент','картинка','имя автора','опубликовано в','создано в','обновлено в','удалено в','category_ID'],
                ]
            );
    });

    it('метод columnFormats правильно определяет форматы для столбцов дат',function (){
        $export = new PostExport($this->userName, $this->date, collect([]));
        $format = NumberFormat::FORMAT_DATE_DDMMYYYY;

        expect($export->columnFormats())->toHaveKeys(['H','I','J','K'])
            ->and($export->columnFormats()['H'])->toBe($format)
            ->and($export->columnFormats()['I'])->toBe($format)
            ->and($export->columnFormats()['J'])->toBe($format)
            ->and($export->columnFormats()['K'])->toBe($format);
    });

    it('метод map правильно форматирует данные',function (){
        $post =  Post::factory()->create([
            'title' => 'тестовый пост',
            'published_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => null,
            'deleted_at' => null,
        ]);
        $mapped = $this->export->map($post);
//        dump($mapped);
//        dump(Date::dateTimeToExcel($post->published_at));
        expect($mapped)->toContain($post->title);
        expect($mapped)->toContain(Date::dateTimeToExcel($post->published_at));
        expect($mapped)->toContain(null);
    });


    it('метод registerEvent применяет форматирование и стили', function (){
        $worksheetMock = m::mock(Worksheet::class);

        //методы которые ниче не возвращают а просто стилизуют
        $worksheetMock->shouldReceive('getColumnDimension->setWidth')->byDefault();
        $worksheetMock->shouldReceive('setCellValue')->byDefault();
        $worksheetMock->shouldReceive('mergeCells')->byDefault();
        $worksheetMock->shouldReceive('getStyle->applyFromArray')->byDefault();


        //методы которые устанавливают значения
        $worksheetMock->shouldReceive('getHighestColumn')->andReturn('L');
        $worksheetMock->shouldReceive('getHighestRow')->andReturn(3);

        //ивенту отдал лист
        $eventMock = m::mock(AfterSheet::class);
        $eventMock->sheet = m::mock(Sheet::class);
        $eventMock->sheet->shouldReceive('getDelegate')->andReturn($worksheetMock);


        //вызов обработчика событий
        $event = $this->export->registerEvents();
        $afterSheet = $event[AfterSheet::class];
        $afterSheet($eventMock);

        //правильно ли подставляются стили и тп.
        $worksheetMock->shouldHaveReceived('getColumnDimension')->with('A');
        $worksheetMock->shouldHaveReceived('getColumnDimension')->with('C');
        $worksheetMock->shouldHaveReceived('getColumnDimension')->with('E');

        $worksheetMock->shouldHaveReceived('setCellValue')->with('A5', 'сгенерировано: пользователь');
        $worksheetMock->shouldHaveReceived('setCellValue')->with('A6','дата: '.$this->date->format('d.m.Y H:i'));

        $worksheetMock->shouldHaveReceived('mergeCells')->with('A1:L1');
        $worksheetMock->shouldHaveReceived('mergeCells')->with('A5:C5');
        $worksheetMock->shouldHaveReceived('mergeCells')->with('A6:C6');

        $worksheetMock->shouldHaveReceived('getStyle')->with('A1:L1');
        $worksheetMock->shouldHaveReceived('getStyle')->with('A2:L2');
        $worksheetMock->shouldHaveReceived('getStyle')->with('A5:C5');
        $worksheetMock->shouldHaveReceived('getStyle')->with('A6:C6');
        $worksheetMock->shouldHaveReceived('getStyle')->with('A2:L3');
    });

});





