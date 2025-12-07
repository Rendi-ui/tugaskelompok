<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemilikResource\Pages;
use App\Models\Pemilik;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PemilikResource extends Resource
{
    protected static ?string $model = Pemilik::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Pemilik';
    protected static ?string $pluralLabel = 'Pemilik';
    protected static ?string $modelLabel = 'Pemilik';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_pemilik')
                ->label('Nama Pemilik')
                ->required()
                ->maxLength(100),

            Forms\Components\TextInput::make('alamat')
                ->label('Alamat')
                ->maxLength(255),

            Forms\Components\TextInput::make('nomor_telepon')
                ->label('Nomor Telepon')
                ->tel()
                ->maxLength(20),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([

            Tables\Columns\TextColumn::make('nama_pemilik')
                ->label('Nama Pemilik')
                ->searchable(),

            Tables\Columns\TextColumn::make('alamat')
                ->label('Alamat')
                ->limit(30),

            Tables\Columns\TextColumn::make('nomor_telepon')
                ->label('Telepon'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make()
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePemiliks::route('/'),
        ];
    }
}
