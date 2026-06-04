<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Site Management';

    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];
    
    public ?string $activeSection = null;


    public function mount(): void
    {
        $tenant = Filament::getTenant();
        $setting = Setting::where('restaurant_id', $tenant->id)->first();
        
        $data = $setting ? $setting->toArray() : [];
        $data['email'] = auth()->user()->email;
        $data['subdomain'] = $tenant->subdomain;
        $data['custom_domain'] = $tenant->custom_domain;
        
        $this->form->fill($data);
    }

    public function setActiveSection(?string $section): void
    {
        $this->activeSection = $section;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Branding Section
                Section::make('General Branding')
                    ->description('Customize how your restaurant appears to customers.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'branding')
                    ->schema([
                        TextInput::make('site_name')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('site_description')
                            ->placeholder('A short description of your restaurant.')
                            ->columnSpanFull(),
                        TextInput::make('home_page_title')
                            ->label('Homepage Hero Title')
                            ->placeholder('e.g. Authentic Italian Cuisine')
                            ->columnSpanFull(),
                        TextInput::make('hero_subtitle')
                            ->label('Homepage Hero Subtitle')
                            ->placeholder('e.g. Discover a world where traditional flavors meet modern innovation.')
                            ->columnSpanFull(),
                        TextInput::make('established_year')
                            ->label('Established Year')
                            ->placeholder('e.g. 2024')
                            ->columnSpanFull(),

                        Section::make('Imagery')
                            ->description('Manage your logos and main hero images.')
                            ->columns(3)
                            ->schema([
                                FileUpload::make('logo')
                                    ->label('Main Logo')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('branding'),
                                
                                FileUpload::make('favicon')
                                    ->label('Favicon')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('branding')
                                    ->helperText('Tab Icon'),

                                FileUpload::make('hero_image')
                                    ->label('Hero Banner')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('branding')
                                    ->helperText('Main Page Image'),
                            ]),
                    ]),

                // Content Section
                Section::make('Homepage Content')
                    ->description('Manage titles and button texts for your homepage.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'content')
                    ->schema([
                        TextInput::make('menu_title')
                            ->label('Menu Section Title')
                            ->default('Our Menu')
                            ->helperText('The title displayed above your food categories.'),
                        Toggle::make('show_menu_in_navbar')
                            ->label('Show Menu Link in Navbar')
                            ->default(true),
                        
                        TextInput::make('explore_button_text')
                            ->label('Hero Primary Button')
                            ->default('Explore Menu'),
                        
                        TextInput::make('book_button_text')
                            ->label('Booking Button Text')
                            ->default('Book Now'),
                        Toggle::make('show_book_in_navbar')
                            ->label('Show Booking Button in Navbar')
                            ->default(true),
                        TextInput::make('footer_text')
                            ->label('Footer Text')
                            ->placeholder('Override the default copyright text.'),
                    ]),

                // Contact Section
                Section::make('Contact Information')
                    ->description('These details appear in your footer.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'contact')
                    ->schema([
                        TextInput::make('address')
                            ->placeholder('e.g. Newroad, Kathmandu'),
                        TextInput::make('contact_phone')
                            ->tel(),
                        TextInput::make('contact_email')
                            ->email(),
                    ]),

                // Social Section
                Section::make('Social Networks')
                    ->description('Add links to your professional social profiles.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'social')
                    ->schema([
                        TextInput::make('facebook_url')
                            ->label('Facebook Profile URL')
                            ->prefix('https://'),
                        TextInput::make('instagram_url')
                            ->label('Instagram Profile URL')
                            ->prefix('https://'),
                        TextInput::make('twitter_url')
                            ->label('Twitter / X URL')
                            ->prefix('https://'),
                        TextInput::make('youtube_url')
                            ->label('YouTube Channel URL')
                            ->prefix('https://'),
                    ]),

                // SEO Section
                Section::make('SEO & Metadata')
                    ->description('Control how your site appears in search engines and social media.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'seo')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('SEO Title')
                            ->placeholder('e.g. Gourmet Haven | Best Italian Restaurant in Kathmandu'),
                        TextInput::make('meta_description')
                            ->label('SEO Description')
                            ->placeholder('Describe your restaurant for search results.'),
                        FileUpload::make('social_sharing_image')
                            ->label('Social Share Image (OG Image)')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('seo')
                            ->helperText('This image is shown when you share your link on social media.'),
                    ]),

                // Preferences Section
                Section::make('Storefront Preferences')
                    ->description('Set the visual theme and behavior of your public site.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'preferences')
                    ->schema([
                        Select::make('theme')
                            ->options([
                                'modern' => 'Modern (Default)',
                                'minimal' => 'Minimalist',
                                'vibrant' => 'Vibrant & Colorful',
                                'dark-luxe' => 'Dark Luxe',
                            ])
                            ->required()
                            ->native(false),
                        ColorPicker::make('primary_color')
                            ->label('Primary Brand Color')
                            ->default('#D11218'),
                        ColorPicker::make('secondary_color')
                            ->label('Secondary Accent Color')
                            ->default('#1f2937'),
                    ]),

                // Localization Section
                Section::make('Localization & Finance')
                    ->description('Set your local currency, taxes, and timezone.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'localization')
                    ->schema([
                        TextInput::make('currency_symbol')
                            ->label('Currency Symbol')
                            ->default('Rs.')
                            ->placeholder('e.g. $, €, Rs.'),
                        TextInput::make('tax_percentage')
                            ->label('Tax Percentage (%)')
                            ->numeric()
                            ->default(13.00)
                            ->suffix('%'),
                        Select::make('timezone')
                            ->label('Timezone')
                            ->options([
                                'Asia/Kathmandu' => 'Asia/Kathmandu (NPT)',
                                'UTC' => 'UTC',
                                'America/New_York' => 'America/New_York (EST)',
                                'Europe/London' => 'Europe/London (GMT)',
                            ])
                            ->default('Asia/Kathmandu')
                            ->native(false),
                    ]),

                // Advanced Section
                Section::make('Advanced Settings')
                    ->description('Inject custom scripts and manage technical configurations.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'advanced')
                    ->schema([
                        Textarea::make('custom_header_scripts')
                            ->label('Header Scripts (HTML)')
                            ->placeholder('<script>...</script>')
                            ->rows(5)
                            ->helperText('Inject code into the <head> of your storefront (e.g. Analytics, Pixels).'),
                        Textarea::make('custom_footer_scripts')
                            ->label('Footer Scripts (HTML)')
                            ->placeholder('<script>...</script>')
                            ->rows(5)
                            ->helperText('Inject code before the closing </body> tag.'),
                    ]),

                // Domain Settings Section
                Section::make('Domain & URL')
                    ->description('Manage how customers access your store.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'domain')
                    ->schema([
                        TextInput::make('subdomain')
                            ->label('Your Subdomain')
                            ->disabled()
                            ->dehydrated(false)
                            ->prefix('https://')
                            ->suffix('.' . config('app.domain'))
                            ->helperText('Your default system URL. Contact support to change this.'),
                        
                        TextInput::make('custom_domain')
                            ->label('Custom Domain')
                            ->placeholder('e.g. www.your-restaurant.com')
                            ->unique('restaurants', 'custom_domain', fn() => Filament::getTenant())
                            ->helperText('Enter your own domain name. Ensure your A record points to our server IP.'),
                    ]),

                // Security Section
                Section::make('Security & Account')
                    ->description('Update your account credentials and security settings.')
                    ->aside()
                    ->hidden(fn() => $this->activeSection !== 'security')
                    ->schema([
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique('users', 'email', auth()->user()),
                        
                        Section::make('Change Password')
                            ->description('Leave blank if you do not want to change your password.')
                            ->schema([
                                TextInput::make('current_password')
                                    ->password()
                                    ->rules(['required_with:password', 'current_password']),
                                TextInput::make('password')
                                    ->label('New Password')
                                    ->password()
                                    ->confirmed()
                                    ->minLength(8),
                                TextInput::make('password_confirmation')
                                    ->password()
                                    ->label('Confirm New Password'),
                            ]),

                        Section::make('Danger Zone')
                            ->description('Irreversible actions for your account.')
                            ->schema([
                                \Filament\Forms\Components\Placeholder::make('delete_account_description')
                                    ->content('Once you delete your account, all of your resources and data will be permanently deleted.')
                                    ->extraAttributes(['class' => 'text-sm text-gray-500']),
                                \Filament\Forms\Components\Actions::make([
                                    \Filament\Forms\Components\Actions\Action::make('deleteAccount')
                                        ->label('Delete Account')
                                        ->color('danger')
                                        ->requiresConfirmation()
                                        ->modalHeading('Delete Your Account?')
                                        ->modalDescription('Are you absolutely sure you want to delete your account? This will permanently remove all your restaurants, orders, and data. This action cannot be undone.')
                                        ->modalSubmitActionLabel('Yes, delete my account')
                                        ->action(function () {
                                            $user = auth()->user();
                                            
                                            // Optional: Handle cleanup of associated restaurants
                                            // $user->restaurants()->delete();
                                            
                                            $user->delete();
                                            
                                            Auth::logout();
                                            
                                            return redirect()->to('/');
                                        }),
                                ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }



    public function save(): void
    {
        $data = $this->form->getState();
        
        // Handle User Update
        if (isset($data['email'])) {
            $user = auth()->user();
            $user->email = $data['email'];
            if (!empty($data['password'])) {
                $user->password = \Illuminate\Support\Facades\Hash::make($data['password']);
            }
            $user->save();
        }

        // Handle Restaurant (Tenant) Update
        $tenant = Filament::getTenant();
        if (array_key_exists('custom_domain', $data)) {
            $tenant->custom_domain = $data['custom_domain'];
            $tenant->save();
        }

        // Handle Setting Update
        unset($data['email'], $data['password'], $data['password_confirmation'], $data['current_password'], $data['custom_domain'], $data['subdomain']);
        
        Setting::updateOrCreate(
            ['restaurant_id' => $tenant->id],
            $data
        );

        Notification::make()
            ->title('Settings and account updated successfully!')
            ->success()
            ->send();
            
        $this->activeSection = null;
    }
}
