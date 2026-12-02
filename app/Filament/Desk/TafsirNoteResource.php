<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TafsirNoteResource\Pages;
use App\Models\TafsirNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TafsirNoteResource extends Resource
{
    protected static ?string $model = TafsirNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Tafsir';

    protected static ?string $modelLabel = 'Quran Tafsir Reader';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('ayah_ref')->label('Ayah')->required()->maxLength(180),
                Forms\Components\TextInput::make('mufassir')->label('Mufassir')->required()->maxLength(180),
                Forms\Components\DatePicker::make('read_on')->label('Read'),
                Forms\Components\TextInput::make('teach_point')->label('Point to teach')->required()->maxLength(180),
                Forms\Components\TextInput::make('volume')->label('Volume')->required()->maxLength(180),
                Forms\Components\Toggle::make('will_teach')->label('Will teach'),
                Forms\Components\Textarea::make('excerpt')->label('Excerpt')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ayah_ref')->label('Ayah')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('mufassir')->label('Mufassir')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('read_on')->label('Read')->date()->sortable(),
                Tables\Columns\TextColumn::make('teach_point')->label('Point to teach')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('volume')->label('Volume')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('will_teach')->label('Will teach')->boolean(),
                Tables\Columns\TextColumn::make('excerpt')->label('Excerpt')->limit(40)->toggleable(),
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
