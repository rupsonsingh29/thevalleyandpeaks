<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\RichEditorPlugins\HeadingIdPlugin;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\ToolbarButtonGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Content')->schema([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')->required()->unique(ignoreRecord: true)->disabled()
                    ->dehydrated(),
                Textarea::make('excerpt')->rows(3)->columnSpanFull(),
                RichEditor::make('content')->required()->columnSpanFull()->toolbarButtons([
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
                FileUpload::make('featured_image')->image()->disk('public')->directory('articles')->columnSpanFull(),

                FileUpload::make('before_image')
                    ->image()
                    ->disk('public')
                    ->directory('articles/before-after')
                    ->nullable()
                    ->helperText('Optional — pair with "After" image to show a before/after slider on the article.'),

                FileUpload::make('after_image')
                    ->image()
                    ->disk('public')
                    ->directory('articles/before-after')
                    ->nullable(),
            ])->columnSpanFull(),

            Section::make('Classification')->schema([
                Select::make('author_id')->relationship('author', 'name')->required()->searchable()->preload(),
                Select::make('category_id')->relationship('category', 'name')->required()->searchable()->preload(),
                Select::make('destinations')->relationship('destinations', 'name')->multiple()->preload(),
                TextInput::make('reading_time')->numeric()->default(5)->suffix('min'),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published', 'scheduled' => 'Scheduled'])
                    ->required()
                    ->live(),
                Toggle::make('is_featured'),
                Toggle::make('is_trending'),
                DateTimePicker::make('published_at')
                    ->timezone('Asia/Kathmandu')
                    ->native(false)
                    ->hidden(fn (Get $get) => $get('status') === 'scheduled'),

                DateTimePicker::make('scheduled_at')
                    ->label('Schedule for')
                    ->seconds(false)
                    ->timezone('Asia/Kathmandu')
                    ->visible(fn (Get $get) => $get('status') === 'scheduled')
                    ->required(),
                // DateTimePicker::make('published_at')
                //     ->timezone('Asia/Kathmandu')
                //     ->native(false),
                // DateTimePicker::make('scheduled_at')
                //     ->label('Schedule for')
                //     ->seconds(false)
                //     ->timezone('Asia/Kathmandu') // change if you schedule in another timezone
                //     ->helperText('Leave empty to use the publish date.'),
                DateTimePicker::make('content_updated_at'),
            ])->columnSpanFull(),

            Section::make('SEO')->schema([
                TextInput::make('meta_title')->columnSpanFull(),
                Textarea::make('meta_description')->rows(2)->columnSpanFull(),
            ]),

            Section::make('FAQs')->schema([
                Repeater::make('faqs')
                    ->relationship()
                    ->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->required()->rows(3),
                        TextInput::make('sort_order')->numeric()->default(0),
                    ])
                    ->orderColumn('sort_order')
                    ->collapsible()
                    ->columnSpanFull(),
            ]),
        ]);
    }
}
