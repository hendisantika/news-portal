<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),

            TextInput::make('slug')
                ->required()
                ->unique(Category::class, 'slug', ignoreRecord: true)
                ->maxLength(255),

            Textarea::make('description')->rows(3),

            Select::make('parent_id')
                ->label('Parent category')
                ->relationship('parent', 'name')
                ->searchable()
                ->preload(),

            TextInput::make('order')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')->default(true),
        ]);
    }
}
