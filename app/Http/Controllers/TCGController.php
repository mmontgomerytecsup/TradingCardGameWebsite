<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TCGController extends Controller
{
    public function index()
    {
        $featuredCards = [
            [
                'name' => 'Aether Dragon',
                'type' => 'Creature',
                'rarity' => 'Legendary',
                'cost' => 7,
                'attack' => 8,
                'health' => 8,
                'description' => 'Flying, Haste. When this enters the battlefield, deal 3 damage to each opponent.',
                'image' => 'https://placehold.co/300x420/1a1a2e/e94560?text=Aether+Dragon',
            ],
            [
                'name' => 'Mystic Sage',
                'type' => 'Creature',
                'rarity' => 'Rare',
                'cost' => 4,
                'attack' => 3,
                'health' => 5,
                'description' => 'Whenever you cast an instant or sorcery, draw a card.',
                'image' => 'https://placehold.co/300x420/16213e/0f3460?text=Mystic+Sage',
            ],
            [
                'name' => 'Shadow Assassin',
                'type' => 'Creature',
                'rarity' => 'Epic',
                'cost' => 5,
                'attack' => 6,
                'health' => 4,
                'description' => 'Deathtouch, Shadow. Can only be blocked by creatures with shadow.',
                'image' => 'https://placehold.co/300x420/0f0f0f/533483?text=Shadow+Assassin',
            ],
            [
                'name' => 'Crystal Guardian',
                'type' => 'Creature',
                'rarity' => 'Uncommon',
                'cost' => 3,
                'attack' => 2,
                'health' => 6,
                'description' => 'Vigilance. Other creatures you control get +1/+1.',
                'image' => 'https://placehold.co/300x420/1a1a2e/00adb5?text=Crystal+Guardian',
            ],
        ];

        $newRelease = [
            'name' => 'Chrono Nexus Expansion',
            'releaseDate' => 'December 15, 2024',
            'description' => 'Journey through time itself with our newest expansion! Chrono Nexus introduces 200+ new cards featuring temporal mechanics, alternate timelines, and legendary creatures from across the ages.',
            'features' => [
                'Time Shift Mechanic - Play cards from previous turns',
                'Timeline Fusion - Combine different eras for powerful combos',
                '20 Legendary Creatures with unique abilities',
                'New Artifact type: Temporal Devices',
            ],
            'image' => 'https://placehold.co/800x400/1a1a2e/e94560?text=Chrono+Nexus+Expansion',
        ];

        $gameInfo = [
            'title' => 'Realm Clash TCG',
            'tagline' => 'Forge Your Destiny in the Battle of Realms',
            'howToPlay' => [
                'Build a deck of at least 40 cards from your collection',
                'Start with 20 life points and draw 7 cards',
                'Play lands to generate mana for casting spells',
                'Summon creatures to attack your opponent',
                'Use instants and sorceries for tactical advantages',
                'Reduce your opponent\'s life to 0 to win!',
            ],
            'cardTypes' => [
                ['name' => 'Creatures', 'icon' => '⚔️', 'description' => 'Living beings that fight for you'],
                ['name' => 'Spells', 'icon' => '✨', 'description' => 'One-time magical effects'],
                ['name' => 'Artifacts', 'icon' => '🔮', 'description' => 'Powerful items with lasting effects'],
                ['name' => 'Lands', 'icon' => '🏔️', 'description' => 'Generate mana to play cards'],
                ['name' => 'Enchantments', 'icon' => '💫', 'description' => 'Ongoing magical effects'],
            ],
        ];

        return view('tgc.index', compact('featuredCards', 'newRelease', 'gameInfo'));
    }

    public function about()
    {
        return view('tgc.about');
    }

    public function cards()
    {
        $allCards = [
            ['name' => 'Fire Elemental', 'type' => 'Creature', 'rarity' => 'Common', 'set' => 'Base Set'],
            ['name' => 'Ice Wizard', 'type' => 'Creature', 'rarity' => 'Uncommon', 'set' => 'Frostborn'],
            ['name' => 'Lightning Bolt', 'type' => 'Spell', 'rarity' => 'Common', 'set' => 'Base Set'],
            ['name' => 'Divine Intervention', 'type' => 'Spell', 'rarity' => 'Rare', 'set' => 'Sacred Ground'],
            ['name' => 'Ancient Golem', 'type' => 'Artifact', 'rarity' => 'Epic', 'set' => 'Relics of Power'],
            ['name' => 'Forest Spirit', 'type' => 'Creature', 'rarity' => 'Uncommon', 'set' => 'Nature\'s Wrath'],
        ];

        return view('tgc.cards', compact('allCards'));
    }
}
