<?php

namespace App\Filament\Books;

use App\Filament\Books\CustomerPortalWholesaleCashResource\Pages;
use App\Models\CustomerPortalWholesaleCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerPortalWholesaleCashResource extends Resource
{
    protected static ?string $model = CustomerPortalWholesaleCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Umberbarn';

    protected static ?string $modelLabel = 'Money · Umberbarn';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
                Forms\Components\DatePicker::make('issued_on')->label('Issued'),
                Forms\Components\TextInput::make('net_amount')->label('Net')->numeric(),
                Forms\Components\Select::make('money_state')->label('Money state')->options(['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid'])->required(),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
                Tables\Columns\TextColumn::make('issued_on')->label('Issued')->date()->sortable(),
                Tables\Columns\TextColumn::make('net_amount')->label('Net')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_state')->label('Money state')->badge()->searchable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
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
