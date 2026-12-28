<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * Starter main menu (Yoda Bot branding). Non-clobbering: seeds only when no
 * menu items exist, so marketer-edited menus are never touched by re-seeding.
 * Website buttons are added in the panel once the site address is known.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (MenuItem::query()->exists()) {
            return;
        }

        $about = MenuItem::query()->create(['action_type' => 'reply', 'position' => 0]);
        $about->translations()->create([
            'lang' => 'en',
            'label' => 'ℹ️ About Yoda Bot',
            'reply_text' => 'Welcome to Yoda Bot! Use this bot for information, updates and support.',
        ]);

        $invite = MenuItem::query()->create(['action_type' => 'invite', 'position' => 1]);
        $invite->translations()->create(['lang' => 'en', 'label' => '🎉 Invite friends']);
    }
}
