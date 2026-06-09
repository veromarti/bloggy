<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BlogSetting;
use Illuminate\Http\UploadedFile;

class TenantSettingsService
{
    public function getSettings(): BlogSetting
    {
        return BlogSetting::query()->firstOrCreate([], $this->defaultSettings());
    }

    public function updateSettings(array $data): BlogSetting
    {
        $settings = $this->getSettings();

        $settings->fill([
            'blog_name' => $data['blog_name'],
            'bio' => $data['bio'] ?? null,
            'background_color' => $data['background_color'],
            'text_color' => $data['text_color'],
            'accent_color' => $data['accent_color'],
            'font_family' => $data['font_family'],
        ]);

        if (array_key_exists('avatar', $data)) {
            $avatarPath = $this->storeAvatar($data['avatar']);

            if ($avatarPath !== null) {
                $settings->avatar_path = $avatarPath;
            }
        }

        $settings->save();

        return $settings;
    }

    public function availableFonts(): array
    {
        return [
            'system' => 'System',
            'serif' => 'Serif',
            'mono' => 'Mono',
        ];
    }

    private function defaultSettings(): array
    {
        return [
            'blog_name' => 'My Blog',
            'bio' => null,
            'avatar_path' => null,
            'background_color' => '#ffffff',
            'text_color' => '#111111',
            'accent_color' => '#2563eb',
            'font_family' => 'system',
        ];
    }

    private function storeAvatar(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('avatars', 'public');
    }
}
