<?php

use App\Exports\UserExport;
use App\Exports\UsersExport;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

it('provides export links on the user list', function () {
    $viewer = User::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($viewer)
        ->get(route('Users.index'))
        ->assertSee(route('Users.export.all.pdf'), false)
        ->assertSee(route('Users.export.all.excel'), false)
        ->assertSee(route('Users.export.single.pdf', $user->id), false)
        ->assertSee(route('Users.export.single.excel', $user->id), false)
        ->assertSee('target="_blank"', false);
});

it('streams individual and general user PDFs', function () {
    $viewer = User::factory()->create();
    $user = User::factory()->create(['name' => 'Usuario PDF']);
    $class = Classes::factory()->create(['name' => 'Yoga PDF']);
    $user->clases()->attach($class->id, ['day_input' => now()]);

    $individualResponse = $this->actingAs($viewer)
        ->get(route('Users.export.single.pdf', $user->id))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->assertStringStartsWith('%PDF-', $individualResponse->getContent());

    $generalResponse = $this->get(route('Users.export.all.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->assertStringStartsWith('%PDF-', $generalResponse->getContent());
});

it('downloads individual and general user spreadsheets with their data', function () {
    $viewer = User::factory()->create();
    $user = User::factory()->create(['name' => 'Usuario Excel']);
    $class = Classes::factory()->create(['name' => 'Pilates Excel']);
    $user->clases()->attach($class->id, ['day_input' => now()]);

    Excel::fake();

    $this->actingAs($viewer)
        ->get(route('Users.export.single.excel', $user->id))
        ->assertOk();

    $this->get(route('Users.export.all.excel'))
        ->assertOk();

    Excel::assertDownloaded("usuario-{$user->id}.xlsx", function (UserExport $export) use ($user): bool {
        return in_array('Clases inscritas', $export->headings(), true)
            && $export->array()[0][1] === $user->name
            && $export->array()[0][7] === 'Pilates Excel';
    });

    Excel::assertDownloaded('usuarios-general.xlsx', function (UsersExport $export) use ($user): bool {
        return $export->collection()->contains(
            fn (array $row): bool => $row[0] === $user->id
                && $row[1] === $user->name
                && $row[7] === 'Pilates Excel'
        );
    });
});

it('generates valid workbooks for the user export classes', function () {
    $user = User::factory()->create();

    $individualWorkbook = Excel::raw(
        new UserExport($user->load('clases')),
        ExcelWriter::XLSX
    );
    $generalWorkbook = Excel::raw(new UsersExport, ExcelWriter::XLSX);

    expect(substr($individualWorkbook, 0, 2))->toBe('PK')
        ->and(substr($generalWorkbook, 0, 2))->toBe('PK');
});

it('returns not found for a missing individual user export', function () {
    $viewer = User::factory()->create();

    $this->actingAs($viewer)
        ->get(route('Users.export.single.pdf', 999999))
        ->assertNotFound();
});
