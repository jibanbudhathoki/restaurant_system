<?php

namespace App\Filament\Superadmin\Resources;

use App\Filament\Superadmin\Resources\RestaurantResource\Pages;
use App\Filament\Superadmin\Resources\RestaurantResource\RelationManagers;
use App\Models\Restaurant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RestaurantResource extends Resource
{
    protected static ?string $model = Restaurant::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('subdomain', \Illuminate\Support\Str::slug($state))),
                        
                        Forms\Components\TextInput::make('subdomain')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->prefix('https://')
                            ->suffix('.' . config('app.domain'))
                            ->alphaDash(),

                        Forms\Components\TextInput::make('custom_domain')
                            ->label('Custom Domain')
                            ->placeholder('e.g. mitho.res')
                            ->unique(ignoreRecord: true)
                            ->helperText('Optional: Use this if the restaurant has their own domain name.'),

                        Forms\Components\Select::make('owner_id')
                            ->relationship('owner', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Forms\Set $set, $state) => $set('owner_email', \App\Models\User::find($state)?->email))
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->unique('users', 'email'),
                                Forms\Components\TextInput::make('password')
                                    ->password()
                                    ->default('password')
                                    ->required(),
                            ]),

                        Forms\Components\TextInput::make('owner_email')
                            ->label('Owner Email')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Select an owner to see email')
                            ->formatStateUsing(fn ($record) => $record?->owner?->email)
                            ->afterStateHydrated(fn ($component, $record) => $component->state($record?->owner?->email)),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Platform Status (Active)')
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Subscription & Plan')
                    ->description('Manage the billing status and trial period for this restaurant.')
                    ->schema([
                        Forms\Components\Select::make('plan_id')
                            ->relationship('plan', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                        
                        Forms\Components\DateTimePicker::make('trial_ends_at')
                            ->label('Trial Ends At')
                            ->columnSpan(1),

                        Forms\Components\DateTimePicker::make('subscription_ends_at')
                            ->label('Subscription Ends At')
                            ->helperText('Setting this to a future date will mark the restaurant as PAID.')
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('Developer API Credentials')
                    ->description('These keys are used for third-party integrations and mobile apps.')
                    ->schema([
                        Forms\Components\TextInput::make('public_key')
                            ->label('Public Key')
                            ->placeholder('Generated after creation...')
                            ->disabled()
                            ->dehydrated(false)
                            ->suffixAction(
                                Forms\Components\Actions\Action::make('copyPublic')
                                    ->icon('heroicon-m-clipboard')
                                    ->action(fn ($state) => $state)
                                    ->extraAttributes(['onclick' => 'navigator.clipboard.writeText(this.parentElement.querySelector("input").value); new FilamentNotification().title("Copied to clipboard").success().send();'])
                            ),
                        Forms\Components\TextInput::make('secret_key')
                            ->label('Secret Key')
                            ->placeholder('Generated after creation...')
                            ->password()
                            ->disabled()
                            ->dehydrated(false)
                            ->suffixAction(
                                Forms\Components\Actions\Action::make('copySecret')
                                    ->icon('heroicon-m-clipboard')
                                    ->action(fn ($state) => $state)
                                    ->extraAttributes(['onclick' => 'navigator.clipboard.writeText(this.parentElement.querySelector("input").value); new FilamentNotification().title("Copied to clipboard").success().send();'])
                            ),
                        
                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('regenerate')
                                ->label('Regenerate Keys')
                                ->color('danger')
                                ->icon('heroicon-m-arrow-path')
                                ->requiresConfirmation()
                                ->visible(fn ($record) => $record !== null)
                                ->action(function (Restaurant $record) {
                                    $record->update([
                                        'public_key' => 'nep_pk_' . \Illuminate\Support\Str::random(32),
                                        'secret_key' => 'nep_sk_' . \Illuminate\Support\Str::random(32),
                                    ]);
                                }),
                        ]),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Restaurant $record) => $record->custom_domain ? $record->custom_domain . ' (Custom)' : $record->subdomain . '.' . config('app.domain')),
                
                Tables\Columns\TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable()
                    ->icon('heroicon-m-user'),

                Tables\Columns\TextColumn::make('categories_count')
                    ->counts('categories')
                    ->label('Categories')
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('menu_items_count')
                    ->counts('menuItems')
                    ->label('Items')
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Payment Status')
                    ->badge()
                    ->getStateUsing(function (Restaurant $record): string {
                        $subscriptionEndsAt = $record->subscription_ends_at ? \Carbon\Carbon::parse($record->subscription_ends_at) : null;
                        $trialEndsAt = $record->trial_ends_at ? \Carbon\Carbon::parse($record->trial_ends_at) : null;

                        if ($subscriptionEndsAt && $subscriptionEndsAt->isFuture()) {
                            return 'Paid';
                        }
                        if ($trialEndsAt && $trialEndsAt->isFuture()) {
                            return 'In Trial';
                        }
                        return 'Expired';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Paid' => 'success',
                        'In Trial' => 'warning',
                        'Expired' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('plan.name')
                    ->label('Current Plan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Starter' => 'gray',
                        'Professional' => 'primary',
                        'Enterprise' => 'success',
                        default => 'warning',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('trial_ends_at')
                    ->label('Trial Status')
                    ->dateTime()
                    ->description(function (Restaurant $record) {
                        if (!$record->trial_ends_at) return null;
                        $days = now()->diffInDays($record->trial_ends_at, false);
                        return $days > 0 ? "$days days remaining" : "Expired";
                    })
                    ->color(function (Restaurant $record) {
                        if (!$record->trial_ends_at) return 'gray';
                        return now()->diffInDays($record->trial_ends_at, false) > 0 ? 'success' : 'danger';
                    })
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Status'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
                Tables\Filters\SelectFilter::make('plan_id')
                    ->label('Filter by Plan')
                    ->relationship('plan', 'name'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('impersonate')
                        ->label('Login as Owner')
                        ->icon('heroicon-m-finger-print')
                        ->color('warning')
                        ->url(fn (Restaurant $record) => "/admin/{$record->subdomain}/login")
                        ->openUrlInNewTab(),

                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    
                    Tables\Actions\Action::make('approve')
                        ->label('Approve')
                        ->icon('heroicon-m-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn (Restaurant $record) => !$record->is_active)
                        ->action(fn (Restaurant $record) => $record->update(['is_active' => true])),
                    
                    Tables\Actions\Action::make('suspend')
                        ->label('Suspend')
                        ->icon('heroicon-m-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Restaurant $record) => $record->is_active)
                        ->action(fn (Restaurant $record) => $record->update(['is_active' => false])),

                    Tables\Actions\DeleteAction::make(),
                ])->icon('heroicon-m-ellipsis-vertical')
                  ->tooltip('More Actions'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageRestaurants::route('/'),
        ];
    }
}
