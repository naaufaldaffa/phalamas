<?php

namespace App\Filament\Resources\ArticleNews\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleNewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Judul Berita')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        function (
                            Set $set,
                            ?string $state,
                            string $operation
                        ): void {
                            if ($operation === 'create') {
                                $set(
                                    'slug',
                                    Str::slug($state ?? '')
                                );
                            }
                        }
                    )
                    ->columnSpanFull(),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->readOnly()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                FileUpload::make('thumbnail')
                    ->label('Thumbnail Berita')
                    ->image()
                    ->disk('public')
                    ->directory('news-thumbnails')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->required()
                    ->columnSpanFull(),

                RichEditor::make('content')
                    ->label('Isi Berita')
                    ->required()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('news-content')
                    ->fileAttachmentsVisibility('public')
                    ->columnSpanFull(),

                    Select::make('is_featured')
                    ->label('Berita Unggulan')
                    ->options([
                        'featured' => 'Unggulan',
                        'not_featured' => 'Biasa',
                    ])
                    ->default('not_featured')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
