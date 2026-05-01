<?php

namespace App\Repository;

use App\Models\UserModel;

final class UserRepository
{
    /**
     * Finds a user by ID, returns null if not found or soft-deleted.
     */
    public function findById(int $id): ?UserModel
    {
        return UserModel::find($id);
    }

    /**
     * Finds a user by username, returns null if not found or soft-deleted.
     */
    public function findByUsername(string $username): ?UserModel
    {
        return UserModel::where('username', $username)->first();
    }

    /**
     * Creates a new user with a hashed password.
     */
    public function create(string $username, string $passwordHash): UserModel
    {
        return UserModel::create([
            'username'      => $username,
            'password_hash' => $passwordHash,
        ]);
    }

    /**
     * Checks whether a username is already taken (including soft-deleted).
     */
    public function existsByUsername(string $username): bool
    {
        return UserModel::withTrashed()
            ->where('username', $username)
            ->exists();
    }
}