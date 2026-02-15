<?php
require_once __DIR__ . '/../Repository/UserRepositoryInterface.php';

/**
 * Contiene la lógica de negocio.
 * Principio SRP aplicado correctamente.
 */
class UserService
{
    private UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function create(User $user): bool
    {
        if (empty($user->name) || empty($user->email) || empty($user->password)) {
            throw new Exception("Todos los campos son obligatorios.");
        }

        return $this->repository->create($user);
    }

    public function getById(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function getAll(): array
    {
        return $this->repository->findAll();
    }

    public function update(User $user): bool
    {
        if (!$user->id) {
            throw new Exception("El ID es obligatorio para actualizar.");
        }

        return $this->repository->update($user);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
