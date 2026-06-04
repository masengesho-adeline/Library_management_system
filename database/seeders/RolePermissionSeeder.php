<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Book permissions
            'book-list', 'book-create', 'book-edit', 'book-delete',
            // Category permissions
            'category-list', 'category-create', 'category-edit', 'category-delete',
            // User permissions
            'user-list', 'user-create', 'user-edit', 'user-delete',
            // Borrow permissions
            'borrow-list', 'borrow-create', 'borrow-return', 'borrow-renew',
            // Fine permissions
            'fine-list', 'fine-pay', 'fine-waive',
            // Report permissions
            'report-view',
            // Review permissions
            'review-create', 'review-moderate',
            // Badge/Challenge permissions
            'badge-manage', 'challenge-manage',
            // Book Club permissions
            'club-manage',
            // System permissions
            'system-config', 'activity-log-view',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Admin - all permissions
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Librarian
        $librarian = Role::create(['name' => 'librarian']);
        $librarian->givePermissionTo([
            'book-list', 'book-create', 'book-edit',
            'category-list', 'category-create', 'category-edit',
            'user-list',
            'borrow-list', 'borrow-create', 'borrow-return', 'borrow-renew',
            'fine-list', 'fine-pay', 'fine-waive',
            'report-view',
            'review-moderate',
        ]);

        // Client (Student)
        $client = Role::create(['name' => 'client']);
        $client->givePermissionTo([
            'book-list',
            'borrow-list',
            'fine-list',
            'review-create',
        ]);

        // Parent
        $parent = Role::create(['name' => 'parent']);
        $parent->givePermissionTo([
            'book-list',
            'borrow-list',
            'fine-list',
            'report-view',
        ]);
    }
}
