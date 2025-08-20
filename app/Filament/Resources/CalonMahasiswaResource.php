<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CalonMahasiswaResource\Pages;
use App\Models\CalonMahasiswa;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CalonMahasiswaResource extends Resource
{
    protected static ?string $model = CalonMahasiswa::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Penerimaan Mahasiswa Baru';
    protected static ?string $navigationLabel = 'Calon Mahasiswa';
    protected static ?string $modelLabel = 'Calon Mahasiswa';

    public static function form(Form $form): Form
    {
        $fakultasOptions = array_keys(CalonMahasiswa::FAKULTAS);

        return $form->schema([
            Forms\Components\TextInput::make('nama')
                ->label('Nama')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('fakultas')
                ->label('Fakultas')
                ->options(array_combine($fakultasOptions, $fakultasOptions))
                ->required()
                ->reactive()
                ->afterStateUpdated(function (Set $set) {
                    $set('program_studi', null);
                }),

            Forms\Components\Select::make('program_studi')
                ->label('Program Studi')
                ->required()
                ->options(function (Get $get) {
                    $f = $get('fakultas');
                    if (!$f || !isset(CalonMahasiswa::FAKULTAS[$f])) return [];
                    $list = CalonMahasiswa::FAKULTAS[$f];
                    return array_combine($list, $list);
                })
                ->helperText('Opsi menyesuaikan fakultas'),

            Forms\Components\TextInput::make('tahun_masuk')
                ->label('Tahun Masuk')
                ->numeric()
                ->minValue(2023)
                ->rules(['integer','digits:4','min:2023'])
                ->required()
                ->placeholder('mis. 2024'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        $fakultasOptions = array_keys(CalonMahasiswa::FAKULTAS);
        $prodiFlat = [];
        foreach (CalonMahasiswa::FAKULTAS as $f => $prodis) {
            foreach ($prodis as $p) $prodiFlat[$p] = $p;
        }

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('No')->sortable(),
                Tables\Columns\TextColumn::make('nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fakultas')->toggleable()->sortable(),
                Tables\Columns\TextColumn::make('program_studi')->toggleable()->sortable(),
                Tables\Columns\TextColumn::make('tahun_masuk')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('fakultas')
                    ->options(array_combine($fakultasOptions, $fakultasOptions)),
                Tables\Filters\SelectFilter::make('program_studi')
                    ->options($prodiFlat),
                Tables\Filters\Filter::make('tahun_masuk')
                    ->form([
                        Forms\Components\TextInput::make('tahun')->numeric()->minValue(2023)->label('Tahun >='),
                    ])
                    ->query(function ($query, array $data) {
                        return isset($data['tahun']) && $data['tahun']
                            ? $query->where('tahun_masuk', '>=', (int)$data['tahun'])
                            : $query;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCalonMahasiswas::route('/'),
            'create' => Pages\CreateCalonMahasiswa::route('/create'),
            'view' => Pages\ViewCalonMahasiswa::route('/{record}'),
            'edit' => Pages\EditCalonMahasiswa::route('/{record}/edit'),
        ];
    }
}
