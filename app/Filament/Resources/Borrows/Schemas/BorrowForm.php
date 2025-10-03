<?php

namespace App\Filament\Resources\Borrows\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class BorrowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')->label('User')->relationship('user', 'name')->required(),
                DatePicker::make('borrowed_at')->label('Borrowed At')->required(),
                DatePicker::make('due_at')->label('Due At')->required(),
                DatePicker::make('returned_at')->label('Returned At')->nullable(),
                Select::make('status')->label('Status')->options([
                    'dipinjam' => 'Dipinjam',
                    'dikembalikan' => 'Dikembalikan',
                    'terlambat' => 'Terlambat',
                ])->required(),  
                Select::make('book_id')->label('Book')->relationship('book', 'title')->required(),

            ]);
    }
}
