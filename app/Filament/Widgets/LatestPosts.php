<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestPosts extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 1;

    protected static ?string $heading = 'Berita terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Post::query()->latest('published_at')->limit(5))
            ->paginated(false)
            ->recordUrl(fn (Post $r) => PostResource::getUrl('edit', ['record' => $r]))
            ->columns([
                TextColumn::make('title')->label('Judul')->limit(45)
                    ->description(fn (Post $r) => $r->published_at?->translatedFormat('d M Y')),
                TextColumn::make('status')->label('')->badge()->alignEnd(),
            ])
            ->headerActions([
                Action::make('new')->label('Tulis berita')->icon('heroicon-m-plus')->url(PostResource::getUrl('create')),
            ])
            ->emptyStateHeading('Belum ada berita');
    }
}
