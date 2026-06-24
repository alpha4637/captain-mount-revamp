<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\WhatsAppConfigResource\Pages;
use App\Filament\Admin\Resources\WhatsAppConfigResource\RelationManagers;
use App\Models\WhatsAppConfig;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WhatsAppConfigResource extends Resource
{
    protected static ?string $model = WhatsAppConfig::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('trek_id')
                    ->relationship('trek', 'title')
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('phone_number')
                    ->tel()
                    ->required(),
                Forms\Components\Textarea::make('default_message')
                    ->rows(3)
                    ->required(),
                Forms\Components\TextInput::make('custom_message'),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
                Forms\Components\Toggle::make('is_navbar')
                    ->label('Navbar Book Now Config')
                    ->disabled()
                    ->helperText('This config is used for the Book Now button in the navbar and cannot be deleted.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('trek.title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('phone_number')->searchable(),
                Tables\Columns\TextColumn::make('default_message')->limit(30),
                Tables\Columns\TextColumn::make('custom_message')->searchable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($record) => !$record->is_navbar),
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
            'index' => Pages\ListWhatsAppConfigs::route('/'),
            'create' => Pages\CreateWhatsAppConfig::route('/create'),
            'edit' => Pages\EditWhatsAppConfig::route('/{record}/edit'),
        ];
    }
}
