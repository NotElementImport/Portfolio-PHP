<?php

namespace App\Services;

use App\Dto\CredentialDto;
use App\Models\UserModel;
use DomainException;

/**
 * Holds the current request's session identity.
 *
 * By default the context is a guest. AuthMiddleware calls SetCredential()
 * after validating the JWT, making the context authorized.
 *
 * The UserModel is loaded lazily on first access and cached for the request lifetime.
 */
final class CredentialService
{
    private ?CredentialDto $credential = null;
    private ?UserModel     $model      = null;

    public function __construct(
        private UserService $users,
    ) {}

    public function SetCredential(CredentialDto $credential): void
    {
        $this->credential = $credential;
        $this->model      = null; // reset lazy cache on new credential
    }

    public function IsGuest(): bool
    {
        return $this->credential === null;
    }

    public function IsAuthorized(): bool
    {
        return $this->credential !== null;
    }

    public function GetId(): ?int
    {
        return $this->credential?->userId;
    }

    /**
     * @throws DomainException
     */
    public function GetIdOrFail(): int
    {
        return $this->credential?->userId
            ?? throw new DomainException('Unauthorized');
    }

    public function GetModel(): ?UserModel
    {
        if ($this->credential === null)
            return null;

        return $this->model ??= $this->users->getById($this->credential->userId);
    }

    /**
     * @throws DomainException
     */
    public function GetModelOrFail(): UserModel
    {
        return $this->GetModel()
            ?? throw new DomainException('Unauthorized');
    }
}
