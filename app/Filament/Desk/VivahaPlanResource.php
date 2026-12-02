<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VivahaPlanResource\Pages;
use App\Models\VivahaPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VivahaPlanResource extends Resource
{
    protected static ?string $model = VivahaPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Weddings';

    protected static ?string $modelLabel = 'Hindu Wedding Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('couple_names')->label('Couple')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('muhurta_on')->label('Muhurta'),
                Forms\Components\TextInput::make('priest_name')->label('Priest')->required()->maxLength(180),
                Forms\Components\TextInput::make('mandap')->label('Mandap')->required()->maxLength(180),
                Forms\Components\Toggle::make('families_told')->label('Families told'),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('couple_names')->label('Couple')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('muhurta_on')->label('Muhurta')->date()->sortable(),
                Tables\Columns\TextColumn::make('priest_name')->label('Priest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('mandap')->label('Mandap')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('families_told')->label('Families told')->boolean(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
