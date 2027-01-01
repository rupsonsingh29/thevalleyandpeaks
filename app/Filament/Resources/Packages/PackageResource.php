<?php

namespace App\Filament\Resources\Packages;

use App\Filament\RichEditorPlugins\HeadingIdPlugin;
use App\Models\Package;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\ToolbarButtonGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map';


    protected static string | UnitEnum | null $navigationGroup = 'Packages';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()->columnSpanFull()->tabs([
                Tab::make('Details')->columns(2)->schema([
                    TextInput::make('title')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    TextInput::make('slug')->required()->alphaDash()->unique(ignoreRecord: true)->disabled()
                        ->dehydrated(),
                    TextInput::make('category')->required()->datalist(['Trekking', 'Cultural', 'Wildlife']),
                    TextInput::make('destination')->required(),
                    Textarea::make('summary')->required()->columnSpanFull(),
                    RichEditor::make('description')->required()->columnSpanFull()->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'strike', 'superscript', 'subscript', 'link',
                        [ToolbarButtonGroup::make('Heading', ['h1',
                            'h2',
                            'h3',
                            'h4',
                            'h5',
                            'h6'])],
                        [ToolbarButtonGroup::make('Alignment', ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'])],
                        'blockquote',
                        'codeBlock',
                        'link',
                        'bulletList',
                        'orderedList',
                        'table',
                        'attachFiles',
                        'redo',
                        'undo',

                    ])->plugins([
                        HeadingIdPlugin::make(),
                    ]),

                    TextInput::make('duration_days')->numeric()->minValue(1)->required(),
                    Select::make('difficulty')->options(['Easy' => 'Easy', 'Moderate' => 'Moderate', 'Challenging' => 'Challenging']),
                    TextInput::make('max_altitude')->numeric()->suffix('m'),
                    TextInput::make('min_people')->numeric()->minValue(1)->default(1)->required(),
                    TextInput::make('max_people')->numeric()->gte('min_people')->default(12)->required(),
                    TextInput::make('price')->numeric()->minValue(0)->required(),
                    Select::make('currency')->options(['USD' => 'USD', 'NPR' => 'NPR'])->default('USD')->required(),
                    Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required(),
                    Toggle::make('is_featured'),
                ]),
                Tab::make('Content')->schema([
                    FileUpload::make('cover_image')->image()->disk('public')->visibility('public')->directory('packages'),
                    FileUpload::make('gallery')->image()->multiple()->reorderable()->disk('public')->visibility('public')->directory('packages/gallery'),
                    TagsInput::make('highlights'),
                    TagsInput::make('inclusions'),
                    TagsInput::make('exclusions'),
                    Repeater::make('faqs')->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->required(),
                    ])->defaultItems(0),
                    Textarea::make('cancellation_policy')->rows(4),
                ]),
                Tab::make('Itinerary')->schema([
                    Repeater::make('itineraries')->relationship()->orderColumn('sort')->defaultItems(0)->schema([
                        TextInput::make('title')->required(),
                        Textarea::make('description'),
                        TextInput::make('accommodation'),
                        TextInput::make('meals'),
                    ]),
                ]),
                Tab::make('Departures')->schema([
                    Repeater::make('departures')->relationship()->defaultItems(0)->columns(2)->schema([
                        DatePicker::make('start_date')->required(),
                        DatePicker::make('end_date')->required()->afterOrEqual('start_date'),
                        TextInput::make('seats')->numeric()->minValue(1)->required(),
                        TextInput::make('price_override')->numeric()->minValue(0),
                        Select::make('status')->options(['open' => 'Open', 'closed' => 'Closed'])->default('open')->required(),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('category'),
                TextColumn::make('price')->money(fn (Package $record) => $record->currency),
                TextColumn::make('status')->badge(),
                TextColumn::make('bookings_count')->counts('bookings')->label('Bookings'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit' => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}
