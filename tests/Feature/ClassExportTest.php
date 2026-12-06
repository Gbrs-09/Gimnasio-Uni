<?php

use App\Exports\ClassesExport;
use App\Exports\ClassExport;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

it('provides export links on the class list', function () {
    $viewer = User::factory()->create();
    $class = Classes::factory()->create();

    $this->actingAs($viewer)
        ->get(route('Classes.index'))
        ->assertSee(route('Classes.export.all.pdf'), false)
        ->assertSee(route('Classes.export.all.excel'), false)
        ->assertSee(route('Classes.export.single.pdf', $class->id), false)
        ->assertSee(route('Classes.export.single.excel', $class->id), false)
        ->assertSee('target="_blank"', false);
});

it('streams individual and general class PDFs', function () {
    $viewer = User::factory()->create();
    $class = Classes::factory()->create(['name' => 'Clase PDF']);
    $user = User::factory()->create(['name' => 'Usuario inscrito']);
    $class->users()->attach($user->id, ['day_input' => now()]);

    $individualResponse = $this->actingAs($viewer)
        ->get(route('Classes.export.single.pdf', $class->id))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->assertStringStartsWith('%PDF-', $individualResponse->getContent());

    $generalResponse = $this->get(route('Classes.export.all.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->assertStringStartsWith('%PDF-', $generalResponse->getContent());
});

it('downloads individual and general class spreadsheets with their data', function () {
    $viewer = User::factory()->create();
    $class = Classes::factory()->create(['name' => 'Clase Excel']);
    $user = User::factory()->create(['name' => 'Usuario Excel']);
    $class->users()->attach($user->id, ['day_input' => now()]);

    Excel::fake();

    $this->actingAs($viewer)
        ->get(route('Classes.export.single.excel', $class->id))
        ->assertOk();

    $this->get(route('Classes.export.all.excel'))
        ->assertOk();

    Excel::assertDownloaded("clase-{$class->id}.xlsx", function (ClassExport $export) use ($class): bool {
        return in_array('Usuarios inscritos', $export->headings(), true)
            && $export->array()[0][1] === $class->name
            && $export->array()[0][7] === 'Usuario Excel';
    });

    Excel::assertDownloaded('clases-general.xlsx', function (ClassesExport $export) use ($class): bool {
        return $export->collection()->contains(
            fn (array $row): bool => $row[0] === $class->id
                && $row[1] === $class->name
                && $row[7] === 'Usuario Excel'
        );
    });
});

it('generates valid workbooks for the class export classes', function () {
    $class = Classes::factory()->create();

    $individualWorkbook = Excel::raw(
        new ClassExport($class->load('users')),
        ExcelWriter::XLSX
    );
    $generalWorkbook = Excel::raw(new ClassesExport, ExcelWriter::XLSX);

    expect(substr($individualWorkbook, 0, 2))->toBe('PK')
        ->and(substr($generalWorkbook, 0, 2))->toBe('PK');
});

it('returns not found for a missing individual class export', function () {
    $viewer = User::factory()->create();

    $this->actingAs($viewer)
        ->get(route('Classes.export.single.excel', 999999))
        ->assertNotFound();
});
