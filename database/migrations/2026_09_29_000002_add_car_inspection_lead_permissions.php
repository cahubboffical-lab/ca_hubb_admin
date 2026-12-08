<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ([
            'car-inspection-lead-list',
            'car-inspection-lead-update',
            'car-inspection-report-list',
            'car-inspection-report-create',
            'car-inspection-report-update',
            'car-inspection-report-publish',
        ] as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::whereIn('name', [
            'car-inspection-lead-list',
            'car-inspection-lead-update',
            'car-inspection-report-list',
            'car-inspection-report-create',
            'car-inspection-report-update',
            'car-inspection-report-publish',
        ])->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
