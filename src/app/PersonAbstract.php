<?php
declare(strict_types=1);
namespace HTLW3R\WHP;

/**
 * Base class for a person that can book the family car.
 *
 * @author Philipp Ye
 */
abstract class PersonAbstract
{
    /**
     * Create a new person.
     *
     * @param int    $id   User ID.
     * @param string $name Name shown in the form.
     */
    public function __construct(private int $id, private string $name) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}
