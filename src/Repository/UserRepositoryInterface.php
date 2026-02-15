<?php
/**
 * Define el contrato del repositorio.
 * Principio SOLID:
 * - Dependency Inversion Principle (DIP)
 */
interface UserRepositoryInterface
{
    public function create(User $user): bool;
    public function findById(int $id): ?array;
    public function findAll(): array;
    public function update(User $user): bool;
    public function delete(int $id): bool;
}
