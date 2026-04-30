<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->schema([
                Section::make('Content')
                    ->columnSpan(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),

                        TextInput::make('slug')
                            ->required()
                            ->unique(Article::class, 'slug', ignoreRecord: true)
                            ->maxLength(255),

                        Textarea::make('excerpt')
                            ->maxLength(500)
                            ->rows(3),

                        RichEditor::make('body')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Publishing')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->options([
                                Article::STATUS_DRAFT => 'Draft',
                                Article::STATUS_PUBLISHED => 'Published',
                                Article::STATUS_SCHEDULED => 'Scheduled',
                                Article::STATUS_ARCHIVED => 'Archived',
                            ])
                            ->default(Article::STATUS_DRAFT)
                            ->required()
                            ->native(false),

                        DateTimePicker::make('published_at')
                            ->label('Publish at')
                            ->seconds(false),

                        Toggle::make('is_featured')
                            ->label('Featured'),

                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->options(fn () => Category::query()->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('tags')
                            ->relationship('tags', 'name')
                            ->multiple()
                            ->options(fn () => Tag::query()->pluck('name', 'id'))
                            ->searchable()
                            ->preload(),

                        Select::make('user_id')
                            ->label('Author')
                            ->relationship('author', 'name')
                            ->options(fn () => User::query()->pluck('name', 'id'))
                            ->default(fn () => auth()->id())
                            ->searchable()
                            ->preload()
                            ->required(),

                        FileUpload::make('cover_image')
                            ->image()
                            ->directory('articles/covers')
                            ->imageEditor()
                            ->maxSize(4096)
                            ->dehydrated(false)
                            ->visibility('public'),
                    ]),
            ]),

            Section::make('SEO')
                ->collapsed()
                ->schema([
                    TextInput::make('seo_title')->maxLength(255),
                    Textarea::make('seo_description')->maxLength(500)->rows(2),
                ]),

            Hidden::make('user_id')->default(fn () => auth()->id())->dehydrated(false),
        ]);
    }
}
