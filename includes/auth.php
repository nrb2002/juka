<?php

/**
 * Check whether a user is logged in.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get the currently authenticated user's ID.
 */
function currentUserId(): ?int
{
    return isLoggedIn() ? (int) $_SESSION['user_id'] : null;
}

/**
 * Require an authenticated user.
 */
function requireAuth(): void
{
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * Check whether the current user has a specific role.
 */
function hasRole(string $role): bool
{
    $roles = $_SESSION['roles'] ?? [];

    return in_array($role, $roles, true);
}

/**
 * Restrict access to users with at least one required role.
 */
function requireRole(string ...$requiredRoles): void
{
    requireAuth();

    $userRoles = $_SESSION['roles'] ?? [];

    if (empty(array_intersect($requiredRoles, $userRoles))) {
        http_response_code(403);
        exit('Accès refusé. Vous n’avez pas les autorisations nécessaires.');
    }
}
