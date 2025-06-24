<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\FileAttachmentProviders\SpatieMediaLibraryFileAttachmentProvider;

class Page extends Model implements HasMedia, HasRichContent
{
    use InteractsWithMedia;
    use InteractsWithRichContent;

    protected $fillable = [
        'title',
        'slug',
        'content',
    ];

    public function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function setupRichContent(): void
    {
        $this->registerRichContent('content')
            ->fileAttachmentProvider(SpatieMediaLibraryFileAttachmentProvider::make());
    }
}
