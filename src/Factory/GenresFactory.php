<?php

namespace App\Factory;

use App\Entity\Genres;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Genres>
 */
final class GenresFactory extends PersistentObjectFactory
{
    private array $genres;

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        $this->genres = array_column(\App\Enum\Genres::cases(), 'value');
    }

    #[\Override]
    public static function class(): string
    {
        return Genres::class;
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
            'name' => self::faker()->randomElement($this->genres),
            'deleted' => false,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Genres $genres): void {})
        ;
    }
}
