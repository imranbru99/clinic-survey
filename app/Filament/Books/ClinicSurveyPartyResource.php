<?php

namespace App\Filament\Books;

use App\Filament\Books\ClinicSurveyPartyResource\Pages;
use App\Models\ClinicSurveyParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicSurveyPartyResource extends Resource
{
    protected static ?string $model = ClinicSurveyParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Clinic Survey';

    protected static ?string $modelLabel = 'Accounts · Clinic Survey';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('patient_name')->label('Patient')->required()->maxLength(180),
                Forms\Components\TextInput::make('chart_no')->label('Chart')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\DatePicker::make('next_visit')->label('Next visit'),
                Forms\Components\TextInput::make('open_balance')->label('Open balance')->numeric(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient_name')->label('Patient')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chart_no')->label('Chart')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_visit')->label('Next visit')->date()->sortable(),
                Tables\Columns\TextColumn::make('open_balance')->label('Open balance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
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
