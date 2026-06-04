<?php

namespace App\Filament\Superadmin\Pages;

use App\Models\PlatformSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Actions\Action;

class PlatformSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.superadmin.pages.platform-settings';

    protected static ?string $navigationLabel = 'Platform Settings';

    protected static ?string $title = 'Platform Settings';
    
    protected static ?int $navigationSort = 100;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(PlatformSetting::get()->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('General Branding')
                    ->description('Manage your platform identity and visuals.')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('site_name')
                                ->label('Platform Name')
                                ->required(),
                            FileUpload::make('logo')
                                ->image()
                                ->directory('platform')
                                ->visibility('public'),
                            FileUpload::make('favicon')
                                ->image()
                                ->directory('platform')
                                ->visibility('public')
                                ->label('Favicon (Tab Icon)')
                                ->helperText('Square image (32x32)'),
                            TextInput::make('site_title_suffix')
                                ->label('SEO Title Suffix')
                                ->helperText('Appears after the "|" in the browser tab.')
                                ->placeholder('Best Restaurant Management Software in Nepal')
                                ->columnSpanFull(),
                        ]),
                    ]),

                Section::make('Landing Page Hero Section')
                    ->description('Edit the main content of your homepage hero area.')
                    ->schema([
                        TextInput::make('hero_badge')
                            ->label('Top Badge Text')
                            ->helperText('Example: Nepal\'s Trusted Restaurant POS 🇳🇵'),
                        TextInput::make('hero_title')
                            ->label('Main Headline')
                            ->required(),
                        Textarea::make('hero_subtitle')
                            ->label('Sub-headline Text')
                            ->rows(3),
                        TextInput::make('hero_cta_text')
                            ->label('Call to Action Button'),
                    ]),

                Section::make('Registration & Onboarding')
                    ->description('Control how new restaurants join your platform.')
                    ->schema([
                        Toggle::make('allow_new_registrations')
                            ->label('Enable New Signups')
                            ->helperText('If disabled, the registration page will show a "Coming Soon" message.')
                            ->default(true),
                    ]),

                Section::make('Contact & Support')
                    ->description('Global contact information for the platform.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('contact_email')
                                ->email()
                                ->label('Support Email'),
                            TextInput::make('contact_phone')
                                ->tel()
                                ->label('Support Phone'),
                        ]),
                        Textarea::make('address')
                            ->rows(3),
                    ]),

                Section::make('Social Connectivity')
                    ->description('Official social media presence.')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('facebook_url')
                                ->label('Facebook URL')
                                ->placeholder('facebook.com/your-page'),
                            TextInput::make('instagram_url')
                                ->label('Instagram URL')
                                ->placeholder('instagram.com/your-profile'),
                            TextInput::make('twitter_url')
                                ->label('Twitter (X) URL')
                                ->placeholder('x.com/your-profile'),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Changes')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            
            PlatformSetting::get()->update($data);

            Notification::make()
                ->success()
                ->title('Settings Saved')
                ->body('Global platform configurations have been updated successfully.')
                ->send();
        } catch (\Exception $exception) {
            Notification::make()
                ->danger()
                ->title('Error')
                ->body('Something went wrong while saving settings.')
                ->send();
        }
    }
}
