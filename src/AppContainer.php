<?php

namespace App;

use Illuminate\Container\Container;

/**
 * Extends Illuminate Container to override PSR-11 has() behavior.
 *
 * Illuminate's has() only returns true for explicitly bound abstracts,
 * which causes Slim's CallableResolver to bypass the container for
 * unregistered classes and instantiate them manually with wrong arguments.
 *
 * By returning true for any existing class, Slim always delegates
 * instantiation to the container, which handles full autowiring.
 */
final class AppContainer extends Container
{
    public function has(string $id): bool
    {
        return class_exists($id) || parent::has($id);
    }
}
