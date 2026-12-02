<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\Office;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.manage-settings';

    protected static ?string $navigationGroup = 'Admin';

    protected static ?string $title = 'Settings';

    protected static ?string $navigationLabel = 'Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'company_name' => Setting::getValue('company_name', 'Quietworks'),
            'legal_name' => Setting::getValue('legal_name', 'Quietworks Retail Audit Log'),
            'tagline' => Setting::getValue('tagline', 'Retail Audit Log in Rome'),
            'logo_path' => str_starts_with((string) Setting::getValue('logo_path', ''), 'logos/') ? Setting::getValue('logo_path') : null,
            'brand_color' => Setting::getValue('brand_color', '#7c2d12'),
            'country' => Setting::getValue('country', 'Italy'),
            'city' => Setting::getValue('city', 'Rome'),
            'currency' => Setting::getValue('currency', 'EUR'),
            'address' => Setting::getValue('address', '165 Via del Corso, Rome'),
            'timezone' => Setting::getValue('timezone', 'Europe/Rome'),
            'locale' => Setting::getValue('locale', 'it_IT'),
            'company_phone' => Setting::getValue('company_phone', '+3900000065'),
            'company_email' => Setting::getValue('company_email', 'hello@retail-audit-log.test'),
            'whatsapp' => Setting::getValue('whatsapp', '3900000065'),
            'service_area' => Setting::getValue('service_area', 'Rome, Italy'),
            'tax_name' => Setting::getValue('tax_name', 'IVA'),
            'tax_rate' => Setting::getValue('tax_rate', '22'),
            'invoice_prefix' => Setting::getValue('invoice_prefix', 'QUIE-0065'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Name and mark')->schema([
                    Forms\Components\TextInput::make('company_name')->label('Business name')->required(),
                    Forms\Components\TextInput::make('legal_name')->label('Legal name'),
                    Forms\Components\TextInput::make('tagline')->label('Tagline')->columnSpanFull(),
                    Forms\Components\FileUpload::make('logo_path')->label('Logo')->image()->disk('public')->directory('logos')->visibility('public')->imagePreviewHeight('80'),
                    Forms\Components\ColorPicker::make('brand_color')->label('Brand color')->required(),
                ])->columns(2),
                Forms\Components\Section::make('Country and money')->schema([
                    Forms\Components\Select::make('country')->options(array_combine(array_keys(Office::catalog()), array_keys(Office::catalog())))->searchable()->live()->afterStateUpdated(function (?string $state, Set $set): void {
                        $profile = Office::profile($state);
                        if (!$profile) {
                            return;
                        }
                        $set('currency', $profile['currency']);
                        $set('tax_name', $profile['tax_name']);
                        $set('tax_rate', $profile['tax_rate']);
                        $set('timezone', $profile['timezone']);
                        $set('locale', $profile['locale']);
                    }),
                    Forms\Components\TextInput::make('city')->required(),
                    Forms\Components\TextInput::make('currency')->label('Currency code')->required()->maxLength(8),
                    Forms\Components\TextInput::make('timezone'),
                    Forms\Components\TextInput::make('locale'),
                    Forms\Components\TextInput::make('tax_name')->label('Tax name'),
                    Forms\Components\TextInput::make('tax_rate')->numeric()->suffix('%'),
                    Forms\Components\TextInput::make('invoice_prefix')->label('Invoice prefix'),
                    Forms\Components\Textarea::make('address')->rows(2)->columnSpanFull(),
                ])->columns(2),
                Forms\Components\Section::make('How customers reach you')->schema([
                    Forms\Components\TextInput::make('company_phone')->label('Phone'),
                    Forms\Components\TextInput::make('company_email')->label('Email')->email(),
                    Forms\Components\TextInput::make('whatsapp')->helperText('Digits only, used for the WhatsApp button'),
                    Forms\Components\TextInput::make('service_area'),
                ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        foreach ($state as $key => $value) {
            if (is_array($value)) {
                $value = $value[0] ?? '';
            }
            if ($key === 'logo_path' && ($value === null || $value === '')) {
                continue;
            }
            Setting::setValue($key, (string) ($value ?? ''));
        }
        Notification::make()->title('Settings saved. The site and admin brand use these values.')->success()->send();
    }
}
