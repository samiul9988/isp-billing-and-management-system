<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionGroups = [
            'dashboard' => ['view'],
            'customers' => ['view', 'create', 'edit', 'delete', 'import', 'backup'],
            'packages' => ['view', 'create', 'edit', 'delete'],
            'billing' => ['view', 'generate', 'payment', 'bulk-recharge'],
            'crm' => ['view', 'leads', 'deals'],
            'tickets' => ['view', 'create', 'edit', 'delete', 'assign'],
            'network' => ['view', 'create', 'edit', 'delete'],
            'mikrotik' => ['view', 'create', 'edit', 'sync'],
            'inventory' => ['view', 'create', 'edit', 'delete'],
            'accounts' => ['view', 'create', 'edit', 'reports'],
            'bandwidth' => ['view', 'create', 'edit', 'delete'],
            'hotspot' => ['view', 'create', 'edit', 'delete'],
            'hr' => ['view', 'create', 'edit', 'delete'],
            'sms' => ['view', 'send', 'templates'],
            'settings' => ['view', 'edit'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
        ];

        $permissions = [];

        foreach ($permissionGroups as $group => $actions) {
            foreach ($actions as $action) {
                $name = "{$group}.{$action}";
                $permissions[$name] = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        }

        // Super Admin - All permissions
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Admin - Most permissions except system settings
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all()->filter(function ($permission) {
            return !in_array($permission->name, [
                'settings.view', 'settings.edit',
                'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
                'mikrotik.sync',
            ]);
        }));

        // Accountant - Billing, payments, accounts, reports
        $accountant = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions([
            'dashboard.view',
            'customers.view',
            'billing.view', 'billing.generate', 'billing.payment', 'billing.bulk-recharge',
            'accounts.view', 'accounts.create', 'accounts.edit', 'accounts.reports',
            'packages.view',
            'tickets.view',
        ]);

        // Support - Tickets, customers (view only), leads
        $support = Role::firstOrCreate(['name' => 'Support', 'guard_name' => 'web']);
        $support->syncPermissions([
            'dashboard.view',
            'customers.view',
            'tickets.view', 'tickets.create', 'tickets.edit', 'tickets.delete', 'tickets.assign',
            'crm.view', 'crm.leads',
        ]);

        // HR Manager - HR module permissions
        $hrManager = Role::firstOrCreate(['name' => 'HR Manager', 'guard_name' => 'web']);
        $hrManager->syncPermissions([
            'dashboard.view',
            'hr.view', 'hr.create', 'hr.edit', 'hr.delete',
        ]);

        // Field Agent - Customers (view), payments (collect), tickets (update)
        $fieldAgent = Role::firstOrCreate(['name' => 'Field Agent', 'guard_name' => 'web']);
        $fieldAgent->syncPermissions([
            'dashboard.view',
            'customers.view',
            'billing.payment',
            'tickets.view', 'tickets.edit',
        ]);
    }
}
