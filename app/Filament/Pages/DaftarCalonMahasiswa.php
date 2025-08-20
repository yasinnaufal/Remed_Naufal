<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\CalonMahasiswa;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class DaftarCalonMahasiswa extends Page implements HasTable
{
    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';
    protected static string $view = 'filament.pages.daftar-calon-mahasiswa';
    protected static ?string $navigationGroup = 'Penerimaan Mahasiswa Baru';
    protected static ?string $navigationLabel = 'Daftar (View Only)';

    public function table(Table $table): Table
    {
        return $table
            ->query(CalonMahasiswa::query())
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('No')->sortable(),
                Tables\Columns\TextColumn::make('nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fakultas'),
                Tables\Columns\TextColumn::make('program_studi'),
                Tables\Columns\TextColumn::make('tahun_masuk'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('fakultas')->options(
                    array_combine(array_keys(CalonMahasiswa::FAKULTAS), array_keys(CalonMahasiswa::FAKULTAS))
                ),
            ])
            ->actions([]); // view-only
    }
}
