<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GranthaBookResource\Pages;
use App\Models\GranthaBook;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GranthaBookResource extends Resource
{
    protected static ?string $model = GranthaBook::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationLabel = 'Library';

    protected static ?string $modelLabel = 'Hindu Book Library';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('book_title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('author_name')->label('Author')->required()->maxLength(180),
                Forms\Components\TextInput::make('shelf_code')->label('Shelf')->required()->maxLength(180),
                Forms\Components\DatePicker::make('borrowed_on')->label('Borrowed'),
                Forms\Components\TextInput::make('borrower')->label('Borrower')->required()->maxLength(180),
                Forms\Components\Toggle::make('returned')->label('Returned'),
                Forms\Components\Textarea::make('subject')->label('Subject')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('book_title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('author_name')->label('Author')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shelf_code')->label('Shelf')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('borrowed_on')->label('Borrowed')->date()->sortable(),
                Tables\Columns\TextColumn::make('borrower')->label('Borrower')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('returned')->label('Returned')->boolean(),
                Tables\Columns\TextColumn::make('subject')->label('Subject')->limit(40)->toggleable(),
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
