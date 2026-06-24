<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TrekResource\Pages;
use App\Filament\Admin\Resources\TrekResource\RelationManagers;
use App\Models\Trek;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;

class TrekResource extends Resource
{
    protected static ?string $model = Trek::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('trek_distance')
                    ->label('Trek Distance (km)')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.1)
                    ->nullable(),
                Forms\Components\TextInput::make('max_altitude')
                    ->label('Max Altitude (ft)')
                    ->numeric()
                    ->minValue(0)
                    ->step(1)
                    ->nullable(),
                Forms\Components\Select::make('region')
                    ->label('Region (State)')
                    ->options([
                        'Jammu & Kashmir' => 'Jammu & Kashmir',
                        'Himachal Pradesh' => 'Himachal Pradesh',
                        'Uttarakhand' => 'Uttarakhand',
                        'Sikkim' => 'Sikkim',
                        'West Bengal' => 'West Bengal',
                        'Arunachal Pradesh' => 'Arunachal Pradesh',
                        'Assam' => 'Assam',
                        'Meghalaya' => 'Meghalaya',
                        'Nagaland' => 'Nagaland',
                        'Manipur' => 'Manipur',
                        'Mizoram' => 'Mizoram',
                        'Tripura' => 'Tripura',
                        'Other' => 'Other',
                    ])
                    ->searchable()
                    ->nullable(),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('description')
                    ->required(),
                Forms\Components\FileUpload::make('featured_image')
                    ->image()
                    ->disk('treks')
                    ->directory('featured'),
                Forms\Components\FileUpload::make('gallery')
                    ->multiple()
                    ->disk('treks')
                    ->directory('gallery'),
                Forms\Components\Select::make('locations')
                    ->label('Locations')
                    ->multiple()
                    ->relationship('locations', 'name', fn ($query) => $query->with(['parent.parent']))
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->full_label)
                    ->preload()
                    ->searchable(),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->step(0.01)
                    ->label('Price (optional)')
                    ->nullable(),
                Forms\Components\Repeater::make('youtube_iframes')
                    ->label('YouTube Iframes')
                    ->schema([
                        Forms\Components\TextInput::make('iframe')
                            ->label('YouTube Iframe Embed Code')
                            ->maxLength(1024),
                    ])
                    ->default([])
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('difficulty_level')
                    ->required(),
                Forms\Components\TextInput::make('duration_days')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('max_participants')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('seo_title')
                    ->maxLength(255),
                Forms\Components\Textarea::make('seo_description'),
                Forms\Components\Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('slug'),
                Tables\Columns\TextColumn::make('price'),
                Tables\Columns\TextColumn::make('difficulty_level'),
                Tables\Columns\TextColumn::make('duration_days'),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('locations')
                    ->label('Locations')
                    ->getStateUsing(fn ($record) => $record->locations->pluck('full_label')->join(', ')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTreks::route('/'),
            'create' => Pages\CreateTrek::route('/create'),
            'edit' => Pages\EditTrek::route('/{record}/edit'),
        ];
    }
}
