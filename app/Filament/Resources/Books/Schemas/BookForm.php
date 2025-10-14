<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Title')->required(),
                TextInput::make('author')->label('Author')->required(),
                TextInput::make('publisher')->label('Publisher')->required(),
                TextInput::make('year_published')->label('Year Published')->required()->numeric(),
                TextInput::make('stock')->label('Stock')->required()->numeric(),
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->required(),
                FileUpload::make('cover_image')->image()->disk('public')->directory('book')->visibility('public')->label('Cover Image')->nullable(),
            ]);
    }
}
