<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HewanResource\Pages;
use App\Models\Hewan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HewanResource extends Resource
{
    protected static ?string $model = Hewan::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('nama_hewan')
                    ->label('Nama Hewan')
                    ->required()
                    ->maxLength(100),

                Forms\Components\TextInput::make('umur')
                    ->label('Umur (tahun)')
                    ->numeric()
                    ->required(),

                Forms\Components\Select::make('jenis_id')
                    ->label('Jenis Hewan')
                    ->relationship('jenis', 'nama_jenis')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('pemilik_id')
                    ->label('Pemilik')
                    ->relationship('pemilik', 'nama_pemilik')
                    ->searchable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('nama_hewan')
                    ->label('Nama Hewan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('umur')
                    ->label('Umur')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jenis.nama_jenis')
                    ->label('Jenis Hewan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pemilik.nama_pemilik')
                    ->label('Pemilik')
                    ->searchable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageHewans::route('/'),
        ];
    }
}
