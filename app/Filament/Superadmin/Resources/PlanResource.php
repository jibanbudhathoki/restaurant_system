<?php

namespace App\Filament\Superadmin\Resources;

use App\Filament\Superadmin\Resources\PlanResource\Pages;
use App\Filament\Superadmin\Resources\PlanResource\RelationManagers;
use App\Models\Plan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Plan Details')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                            Forms\Components\TextInput::make('slug')
                                ->required()
                                ->unique(Plan::class, 'slug', ignoreRecord: true)
                                ->maxLength(255),
                        ]),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Pricing Configuration')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('price_monthly')
                            ->required()
                            ->numeric()
                            ->prefix('रू'),
                        Forms\Components\TextInput::make('price_yearly')
                            ->numeric()
                            ->prefix('रू')
                            ->helperText('Optional yearly pricing discount'),
                    ]),

                Forms\Components\Section::make('Features & Visibility')
                    ->schema([
                        Forms\Components\Repeater::make('features')
                            ->schema([
                                Forms\Components\TextInput::make('feature')
                                    ->required()
                                    ->label('Feature Name')
                                    ->placeholder('e.g., Unlimited Orders'),
                            ])
                            ->columnSpanFull()
                            ->label('Included Features')
                            ->itemLabel(fn (array $state): ?string => $state['feature'] ?? null),
                        
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\Toggle::make('is_popular')
                                ->label('Mark as Popular')
                                ->helperText('Highlights this plan on the landing page'),
                            Forms\Components\Toggle::make('is_active')
                                ->label('Plan is Active')
                                ->default(true),
                            Forms\Components\TextInput::make('sort_order')
                                ->numeric()
                                ->default(0),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('price_monthly')
                    ->prefix('रू ')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price_yearly')
                    ->prefix('रू ')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_popular')
                    ->boolean()
                    ->label('Popular')
                    ->trueColor('success'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit' => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
}
