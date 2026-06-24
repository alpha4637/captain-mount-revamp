<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BlogResource\Pages;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

class BlogResource extends Resource
{
	protected static ?string $model = Blog::class;
	protected static ?string $navigationIcon = 'heroicon-o-document-text';
	protected static ?string $navigationLabel = 'Blogs';
	protected static ?string $pluralLabel = 'Blogs';
	protected static ?string $slug = 'blogs';

	public static function form(Form $form): Form
	{
		return $form
			->schema([
				Forms\Components\TextInput::make('title')->required(),
				RichEditor::make('content')->label('Description')->required(),
				Forms\Components\TextInput::make('author')->required(),
				Forms\Components\DatePicker::make('published_at'),
				FileUpload::make('featured_image')
					->disk('blogs')
					->directory('')
					->image()
					->label('Featured Image')
					->required(),
			]);
	}

	public static function table(Table $table): Table
	{
	// ...existing code...
	$debugEmoji = '\uD83D\uDEA9'; // 🚩
		return $table
			->columns([
				Tables\Columns\TextColumn::make('title')->searchable(),
				Tables\Columns\TextColumn::make('author'),
				Tables\Columns\TextColumn::make('published_at')->date(),
				Tables\Columns\ImageColumn::make('featured_image')->label('Featured Image'),
				Tables\Columns\TextColumn::make('featured_image')
					->label('Image Path')
					->getStateUsing(fn ($record) => $record->featured_image)
					->toggleable(false),
				Tables\Columns\TextColumn::make('image_url')
					->label('Image URL')
					->getStateUsing(fn ($record) => asset('storage/' . $record->featured_image))
					->toggleable(false),
		Tables\Columns\TextColumn::make('debug_column')
		    ->label("Debug 🚩")
		    ->getStateUsing(fn () => 'Resource Active'),
			])
			->filters([
				// Add filters if needed
			]);
	}

	public static function getPages(): array
	{
		return [
			'index' => Pages\ListBlogs::route('/'),
			'create' => Pages\CreateBlog::route('/create'),
			'edit' => Pages\EditBlog::route('/{record}/edit'),
		];
	}
}
