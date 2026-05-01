<?php

namespace App\Services;

use App\Models\UserModel;
use App\Repository\UserRepository;
use DomainException;
use InvalidArgumentException;

final class UserService
{
    public function __construct(
        private UserRepository $repository,
    ) {}

    /**
     * Registers a new user.
     * Throws if username is taken or invalid.
     *
     * @throws InvalidArgumentException
     * @throws DomainException
     */
    public function register(string $username, string $password): UserModel
    {
        if (strlen($username) < 3 || strlen($username) > 32)
            throw new InvalidArgumentException('Username must be between 3 and 32 characters');

        if (strlen($password) < 6)
            throw new InvalidArgumentException('Password must be at least 6 characters');

        if ($this->repository->existsByUsername($username))
            throw new DomainException("Username \"{$username}\" is already taken");

        return $this->repository->create($username, password_hash($password, PASSWORD_BCRYPT));
    }

    /**
     * Finds a user by credentials, returns the model on success.
     * Throws if user not found or password is wrong.
     *
     * @throws DomainException
     */
    public function authenticate(string $username, string $password): UserModel
    {
        $user = $this->repository->findByUsername($username);

        if ($user === null || !password_verify($password, $user->password_hash))
            throw new DomainException('Invalid username or password');

        return $user;
    }

    /**
     * Returns a user by ID or throws if not found.
     *
     * @throws DomainException
     */
    public function getById(int $id): UserModel
    {
        return $this->repository->findById($id)
            ?? throw new DomainException("User #{$id} not found");
    }
}
