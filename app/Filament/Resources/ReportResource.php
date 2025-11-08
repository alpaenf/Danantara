<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportResource\Pages;
use App\Models\Report;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static ?string$navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Laporan')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            )
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('type')
                            ->label('Tipe Laporan')
                            ->options([
                                'annual' => 'Tahunan',
                                'quarterly' => 'Kuartalan',
                                'financial' => 'Keuangan',
                                'sustainability' => 'Keberlanjutan',
                                'other' => 'Lainnya',
                            ])
                            ->required()
                            ->native(false)
                            ->live(),
                        Forms\Components\TextInput::make('year')
                            ->label('Tahun')
                            ->required()
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(2100),
                        Forms\Components\Select::make('quarter')
                            ->label('Kuartal')
                            ->options([
                                1 => 'Q1',
                                2 => 'Q2',
                                3 => 'Q3',
                                4 => 'Q4',
                            ])
                            ->native(false)
                            ->visible(fn (Forms\Get $get) => $get('type') === 'quarterly'),
                        Forms\Components\DatePicker::make('report_date')
                            ->label('Tanggal Laporan')
                            ->native(false),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('File & Media')
                    ->schema([
                        Forms\Components\FileUpload::make('file_path')
                            ->label('File Laporan (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('reports')
                            ->maxSize(51200) // 50MB
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Gambar Cover')
                            ->image()
                            ->directory('reports/covers')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Pengaturan')
                    ->schema([
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Cover'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'annual' => 'Tahunan',
                        'quarterly' => 'Kuartalan',
                        'financial' => 'Keuangan',
                        'sustainability' => 'Keberlanjutan',
                        'other' => 'Lainnya',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('quarter')
                    ->label('Kuartal')
                    ->formatStateUsing(fn ($state) => $state ? "Q{$state}" : '-')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publik')
                    ->boolean(),
                Tables\Columns\TextColumn::make('download_count')
                    ->label('Download')
                    ->sortable(),
                Tables\Columns\TextColumn::make('report_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'annual' => 'Tahunan',
                        'quarterly' => 'Kuartalan',
                        'financial' => 'Keuangan',
                        'sustainability' => 'Keberlanjutan',
                        'other' => 'Lainnya',
                    ]),
                Tables\Filters\SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(fn () => collect(range(date('Y'), 2020))->mapWithKeys(fn ($y) => [$y => $y])),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Publikasi'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('year', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
            'create' => Pages\CreateReport::route('/create'),
            'edit' => Pages\EditReport::route('/{record}/edit'),
        ];
    }
}
