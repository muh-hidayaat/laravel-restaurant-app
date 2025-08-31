<?php

namespace App\Filament\Resources\Foods\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FoodsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->required(),
                TextInput::make('price')
                    ->required(),
                TextInput::make('price_afterdiscount'),
                TextInput::make('percent'),
                TextInput::make('is_promo'),
                TextInput::make('categories_id')
                    ->required(),
            ]);
    }
}
