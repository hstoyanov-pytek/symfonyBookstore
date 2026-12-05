<?php

namespace App\Factory;

use App\Entity\Publisher;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Publisher>
 */
final class PublisherFactory extends PersistentObjectFactory
{
    private array $publishers = [
            'Silver Oak Publishing',
            'Blue Horizon Books',
            'Maple Leaf Press',
            'Starlight Publications',
            'Golden Quill Publishing',
            'Riverstone Press',
            'Moonlight Books',
            'Evergreen Publishing House',
            'Crimson Ink Publishers',
            'Northstar Books',
            'Willow Creek Publishing',
            'Black Raven Press',
            'Sunrise Literary House',
            'Cedar Grove Publishing',
            'Whispering Pines Press',
            'Bright Path Books',
            'Ironwood Publishing',
            'Dreamscape Press',
            'Wildflower Books',
            'Phoenix Feather Publishing',
            'Oceanview Press',
            'Hollow Tree Publishing',
            'Red Lantern Books',
            'Midnight Owl Press',
            'Silver Bell Publishing',
            'Autumn Ridge Books',
            'Cloud Nine Publications',
            'Sapphire Ink Press',
            'Green Valley Publishing',
            'Frostbite Books',
            'Amber Stone Press',
            'Velvet Pages Publishing',
            'Copperfield Books',
            'Lighthouse Literary',
            'Bluebird Publishing',
            'Golden Meadow Press',
            'Twilight House Books',
            'Mystic River Publishing',
            'Stonebridge Press',
            'Paper Moon Publications',
            'Emerald Coast Books',
            'Firefly Publishing',
            'Crescent Moon Press',
            'Oakwood Literary House',
            'Redwood Publishing',
            'Silver Stream Books',
            'Dreamcatcher Press',
            'Sunbeam Publications',
            'Blackthorn Books',
            'Pinnacle Literary Group',
        ];

    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Publisher::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->randomElement($this->publishers),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Publisher $publisher): void {})
        ;
    }
}
