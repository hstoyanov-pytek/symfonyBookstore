<?php

namespace App\Factory;

use App\Entity\Languages;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Languages>
 */
final class LanguagesFactory extends PersistentObjectFactory
{
    private array $languages;

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        $this->languages = array_column(\App\Enum\Languages::cases(), 'value');
    }

    #[\Override]
    public static function class(): string
    {
        return Languages::class;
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
            'name' => self::faker()->randomElement($this->languages),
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
            // ->afterInstantiate(function(Languages $languages): void {})
        ;
    }
}
