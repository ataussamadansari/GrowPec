<?php

namespace App\Filament\Resources\Colleges\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CollegesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('logo')
                    ->disk('public')
                    ->label('Logo')
                    ->circular()
                    ->placeholder('—'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap()
                    ->label('College Name'),
                TextColumn::make('college_mode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'online' => 'primary',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable()
                    ->label('Mode'),
                TextColumn::make('institution_category')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'College' => 'warning',
                        'Institute' => 'info',
                        default => 'primary',
                    })
                    ->placeholder('University')
                    ->sortable()
                    ->label('Category'),
                TextColumn::make('college_type')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->label('Ownership'),
                TextColumn::make('state.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray')
                    ->label('State'),
                TextColumn::make('city.name')
                    ->searchable()
                    ->sortable()
                    ->label('City'),
                TextInputColumn::make('sort_order')
                    ->rules(['required', 'integer', 'min:0'])
                    ->sortable()
                    ->label('Order')
                    ->alignCenter(),
                TextColumn::make('college_courses_count')
                    ->counts('collegeCourses')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->label('Courses'),
                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
                IconColumn::make('status')
                    ->boolean()
                    ->label('Active'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('college_mode')
                    ->options([
                        'regular' => 'Regular (On-Campus)',
                        'online' => 'Online / Distance',
                    ])
                    ->label('Mode'),
                SelectFilter::make('institution_category')
                    ->options([
                        'University' => 'University',
                        'College' => 'College',
                        'Institute' => 'Institute',
                    ])
                    ->label('Category'),
                SelectFilter::make('college_type')
                    ->options([
                        'Private' => 'Private',
                        'Govt' => 'Government',
                        'Deemed' => 'Deemed',
                        'Autonomous' => 'Autonomous',
                    ])
                    ->label('Ownership'),
                SelectFilter::make('state_id')
                    ->relationship('state', 'name')
                    ->searchable()
                    ->preload()
                    ->label('State'),
                TernaryFilter::make('is_featured')
                    ->label('Featured'),
                TernaryFilter::make('status')
                    ->label('Active Status'),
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
