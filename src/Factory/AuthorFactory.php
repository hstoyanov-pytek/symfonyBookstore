<?php

namespace App\Factory;

use App\Entity\Author;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Author>
 */
final class AuthorFactory extends PersistentObjectFactory
{
    private array $authors = [
        'Alexander Whitmore',
        'Eleanor Blackwood',
        'Nathaniel Brooks',
        'Clara Montgomery',
        'Sebastian Hayes',
        'Isabella Thornton',
        'Oliver Bennett',
        'Charlotte Rivers',
        'Ethan Caldwell',
        'Victoria Ashford',
        'Lucas Sterling',
        'Amelia Hawthorne',
        'Benjamin Fletcher',
        'Sophia Lancaster',
        'Daniel Mercer',
        'Grace Holloway',
        'William Prescott',
        'Audrey Sinclair',
        'Henry Wallace',
        'Lillian Frost',
        'Samuel Kingsley',
        'Madeline Cross',
        'Thomas Everly',
        'Abigail Rowan',
        'Christopher Wells',
        'Juliette Harper',
        'Andrew Callahan',
        'Margaret Ellis',
        'David Whitaker',
        'Penelope Shaw',
        'Michael Donovan',
        'Rebecca Winters',
        'Jonathan Pierce',
        'Natalie Emerson',
        'Matthew Collins',
        'Elizabeth Monroe',
        'Ryan Fletcher',
        'Catherine Blake',
        'Nicholas Grant',
        'Hannah Mitchell',
        'James Thornton',
        'Emily Carter',
        'Robert Sinclair',
        'Lucy Bennett',
        'Anthony Reid',
        'Samantha Brooks',
        'Charles Morgan',
        'Diana Wells',
        'Peter Lawson',
        'Alice Greenwood',
    ];

    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Author::class;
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
            'name' => self::faker()->randomElement($this->authors),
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
            // ->afterInstantiate(function(Author $author): void {})
        ;
    }
}
