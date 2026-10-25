<?php

namespace App\Filament\Resources\Colleges\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AdmissionSectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'admissionSections';

    protected static ?string $title = 'Admission Process Sections';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('section_key')
                    ->maxLength(100)
                    ->placeholder('e.g. eligibility, process, documents')
                    ->label('Section Key'),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Admission Procedure, Eligibility Criteria')
                    ->label('Section Title'),
                Textarea::make('content')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('General overview or instructions for this admission stage...')
                    ->label('Content'),
                TagsInput::make('items')
                    ->placeholder('Add item or step...')
                    ->columnSpanFull()
                    ->label('Items (Bullet Points / Steps)'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->label('Sort Order'),
                Toggle::make('status')
                    ->default(true)
                    ->label('Active'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->weight('medium')
                    ->label('Title'),
                TextColumn::make('section_key')
                    ->searchable()
                    ->badge()
                    ->placeholder('—')
                    ->label('Key'),
                TextColumn::make('sort_order')
                    ->sortable()
                    ->label('Order'),
                IconColumn::make('status')
                    ->boolean()
                    ->label('Active'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
