<?php

namespace App\Filament\Resources\Releases;

use App\Filament\Resources\Releases\Pages\CreateRelease;
use App\Filament\Resources\Releases\Pages\EditRelease;
use App\Filament\Resources\Releases\Pages\ListReleases;
use App\Models\Release;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use UnitEnum;

class ReleaseResource extends Resource
{
    protected static ?string $model = Release::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::RectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Music';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (
                    Get $get,
                    Set $set,
                    ?string $state,
                    ?string $old,
                    string $operation,
                ): void {
                    $slug = $get('slug');

                    if ($operation === 'create' && (blank($slug) || $slug === Str::slug($old ?? ''))) {
                        $set('slug', Str::slug($state ?? ''));
                    }
                }),

            TextInput::make('slug')
                ->required()
                ->alphaDash()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('sort')
                ->label('Sort order')
                ->integer()
                ->minValue(0)
                ->maxValue(2147483647)
                ->default(0)
                ->required()
                ->helperText('Lower numbers appear first.'),

            Toggle::make('visible')
                ->default(true)
                ->helperText('Show this release in the public API.'),

            Textarea::make('description')
                ->columnSpanFull(),

            FileUpload::make('cover')
                ->image()
                ->rule('image')
                ->disk('public')
                ->directory('releases/covers')
                ->getUploadedFileNameForStorageUsing(
                    fn (TemporaryUploadedFile $file): string => Str::ulid().'.'.$file->extension(),
                )
                ->preventFilePathTampering()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort')->label('Sort order')->sortable(),
                ImageColumn::make('cover')->disk('public'),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('slug')->searchable(),
                IconColumn::make('visible')->boolean(),
            ])
            ->defaultSort(fn (Builder $query): Builder => $query->inDisplayOrder())
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReleases::route('/'),
            'create' => CreateRelease::route('/create'),
            'edit' => EditRelease::route('/{record}/edit'),
        ];
    }
}
