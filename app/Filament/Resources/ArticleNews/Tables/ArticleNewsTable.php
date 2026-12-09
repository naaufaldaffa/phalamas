<?php

namespace App\Filament\Resources\ArticleNews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class ArticleNewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
        ->label('Thumbnail')
        ->disk('public')
        ->visibility('public'),

    TextColumn::make('name')
        ->label('Judul Berita')
        ->searchable()
        ->sortable()
        ->limit(50),

    TextColumn::make('category.name')
        ->label('Kategori')
        ->searchable()
        ->sortable(),

        TextColumn::make('is_featured')
        ->label('Berita Unggulan')
        ->badge()
        ->formatStateUsing(
            fn (string $state): string =>
                $state === 'featured' ? 'Unggulan' : 'Biasa'
        )
        ->color(
            fn (string $state): string =>
                $state === 'featured' ? 'success' : 'gray'
        ),

    TextColumn::make('created_at')
        ->label('Dibuat Pada')
        ->dateTime('d M Y, H:i')
        ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
