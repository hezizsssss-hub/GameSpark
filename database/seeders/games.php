<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class games extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('games')->insert([
            [
                'name' => 'Minecraft',
                'img' => 'images/games/minecraft.jpg',
                'price' => 20,
                'description' => 'Minecraft is a sandbox video game where you can build, explore, and survive in a procedurally generated world made of blocks. Gather resources, craft tools, and create anything you can imagine.',
            ],
            [
                'name' => 'GTA VI',
                'img' => 'images/games/gta-vi.png',
                'price' => 99.99,
                'description' => 'Grand Theft Auto VI is the next installment in Rockstar Games\' open-world action series. Explore a sprawling reimagined Vice City, follow a dual-protagonist story, and experience the series\' signature crime, humor, and chaos.',
            ],
            [
                'name' => 'The Witcher 3',
                'img' => 'images/games/the-witcher-3.jpg',
                'price' => 30,
                'description' => 'The Witcher 3: Wild Hunt is an open-world RPG following Geralt of Rivia as he hunts a legend while a war-ravaged world tears itself apart. A vast story-rich adventure with deep choices, swordplay, and magic.',
            ],
            [
                'name' => 'Grand Theft Auto V',
                'img' => 'images/games/grand-theft-auto-v.jpg',
                'price' => 29.99,
                'description' => 'Grand Theft Auto V is an open-world action-adventure set in the sprawling city of Los Santos. Switch between three criminals to pull off a string of elaborate heists across a living, chaotic world.',
            ],
            [
                'name' => 'Red Dead Redemption 2',
                'img' => 'images/games/red-dead-redemption-2.jpg',
                'price' => 59.99,
                'description' => 'Red Dead Redemption 2 is an epic open-world western following outlaw Arthur Morgan and his gang in the fading days of the Wild West. A sweeping story of loyalty, survival, and a changing America.',
            ],
            [
                'name' => 'The Elder Scrolls V: Skyrim',
                'img' => 'images/games/the-elder-scrolls-v-skyrim.jpg',
                'price' => 39.99,
                'description' => 'The Elder Scrolls V: Skyrim is an open-world fantasy RPG set in the snowy province of Skyrim. Explore ancient dungeons, master magic and combat, and shape your own legend in a richly detailed world.',
            ],
            [
                'name' => 'Fallout 4',
                'img' => 'images/games/fallout-4.jpg',
                'price' => 39.99,
                'description' => 'Fallout 4 is a post-apocalyptic open-world RPG set in a war-torn Boston. Scavenge the Commonwealth, build settlements, customize weapons and armor, and survive in a world reborn from nuclear ash.',
            ],
            [
                'name' => 'Cyberpunk 2077',
                'img' => 'images/games/cyberpunk-2077.jpg',
                'price' => 59.99,
                'description' => 'Cyberpunk 2077 is an open-world RPG set in Night City, a megalopolis obsessed with power and body modification. Play as V, a mercenary chasing a one-of-a-kind implant, in a gritty future.',
            ],
            [
                'name' => 'Elden Ring',
                'img' => 'images/games/elden-ring.jpg',
                'price' => 59.99,
                'description' => 'Elden Ring is an open-world action RPG set in the Lands Between. Explore a vast, haunting world, face challenging enemies and bosses, and forge your own path as you seek to become Elden Lord.',
            ],
            [
                'name' => "Baldur's Gate 3",
                'img' => 'images/games/baldurs-gate-3.jpg',
                'price' => 59.99,
                'description' => "Baldur's Gate 3 is a deep turn-based RPG built on Dungeons & Dragons rules. Assemble a party, shape a story through your choices, and battle across a dark fantasy world full of intrigue.",
            ],
            [
                'name' => 'God of War',
                'img' => 'images/games/god-of-war.jpg',
                'price' => 49.99,
                'description' => 'God of War is an action-adventure following Kratos and his son Atreus on a journey through Norse mythology. A raw, emotional story paired with visceral combat and exploration.',
            ],
            [
                'name' => 'Hogwarts Legacy',
                'img' => 'images/games/hogwarts-legacy.jpg',
                'price' => 59.99,
                'description' => 'Hogwarts Legacy is an open-world RPG set in the Harry Potter universe. Study magic at Hogwarts, master spells and potions, explore the Forbidden Forest, and uncover a hidden history.',
            ],
            [
                'name' => 'Counter-Strike 2',
                'img' => 'images/games/counter-strike-2.jpg',
                'price' => 0,
                'description' => 'Counter-Strike 2 is a tactical first-person shooter pitting terrorists against counter-terrorists in short, intense rounds. Plant or defuse the bomb, complete objectives, and outsmart your opponents.',
            ],
            [
                'name' => 'PUBG: BATTLEGROUNDS',
                'img' => 'images/games/pubg-battlegrounds.jpg',
                'price' => 29.99,
                'description' => 'PUBG: BATTLEGROUNDS is a massive online battle royale where up to 100 players fight to be the last one standing. Scavenge for weapons, gear up, and survive a shrinking battlefield.',
            ],
            [
                'name' => 'Dota 2',
                'img' => 'images/games/dota-2.jpg',
                'price' => 0,
                'description' => 'Dota 2 is a competitive multiplayer MOBA where two teams of five clash in a strategic battle. Choose from a deep roster of heroes, each with unique abilities, to destroy the enemy Ancient.',
            ],
            [
                'name' => 'Team Fortress 2',
                'img' => 'images/games/team-fortress-2.jpg',
                'price' => 0,
                'description' => 'Team Fortress 2 is a class-based team shooter pitting the RED team against BLU. Choose from nine distinct classes, each with unique weapons and playstyles, across fast-paced objective maps.',
            ],
            [
                'name' => 'Stardew Valley',
                'img' => 'images/games/stardew-valley.jpg',
                'price' => 14.99,
                'description' => 'Stardew Valley is a cozy farming sim where you rebuild your grandfather\'s farm, grow crops, raise animals, befriend townsfolk, and uncover the valley\'s secrets at your own pace.',
            ],
            [
                'name' => 'Terraria',
                'img' => 'images/games/terraria.jpg',
                'price' => 9.99,
                'description' => 'Terraria is a 2D sandbox adventure where you dig, build, craft, and battle across a vast generated world. Explore caverns, summon bosses, and create anything from a simple hut to a sprawling fortress.',
            ],
            [
                'name' => 'Among Us',
                'img' => 'images/games/among-us.jpg',
                'price' => 4.99,
                'description' => 'Among Us is a social deduction game where crewmates complete tasks aboard a spaceship while impostors secretly sabotage and eliminate them. Discuss, deduce, and survive in tense multiplayer rounds.',
            ],
            [
                'name' => 'Hades',
                'img' => 'images/games/hades.jpg',
                'price' => 24.99,
                'description' => 'Hades is a rogue-like action game where you defy the god of the dead to escape the Underworld. Battle out of Tartarus with fast, mythological combat and a story that unfolds with every escape.',
            ],
            [
                'name' => 'Hollow Knight',
                'img' => 'images/games/hollow-knight.jpg',
                'price' => 14.99,
                'description' => 'Hollow Knight is a challenging 2D Metroidvania where you explore the ruined kingdom of Hallownest as a silent knight. Discover secrets, defeat ancient foes, and unravel a dark mystery.',
            ],
            [
                'name' => 'Celeste',
                'img' => 'images/games/celeste.jpg',
                'price' => 19.99,
                'description' => 'Celeste is a tight precision-platformer about climbing a mountain while confronting inner doubt. Sharp controls, hand-crafted levels, and a moving story make every jump rewarding.',
            ],
            [
                'name' => 'Sekiro: Shadows Die Twice',
                'img' => 'images/games/sekiro-shadows-die-twice.jpg',
                'price' => 59.99,
                'description' => 'Sekiro: Shadows Die Twice is a challenging action game set in Sengoku-era Japan. Master precise sword combat, deflect attacks, and restore honor in a brutal, mythic showdown.',
            ],
        ]);
    }
}
