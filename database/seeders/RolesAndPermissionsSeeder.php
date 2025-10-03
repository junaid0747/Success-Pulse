<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Clear cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view_dashboard',
            'manage_users',
            'view_users',
            'edit_users',
            'delete_users',
            'manage_categories',
            'view_categories',
            'edit_categories',
            'delete_categories',
            'manage_subcategories',
            'view_subcategories',
            'edit_subcategories',
            'delete_subcategories',
            'manage_interviews',
            'view_interviews',
            'edit_interviews',
            'delete_interviews',
            'manage_business_ideas',
            'view_business_ideas',
            'edit_business_ideas',
            'delete_business_ideas',
            'manage_business_news',
            'view_business_news',
            'edit_business_news',
            'delete_business_news',
            'manage_success_stories',
            'view_success_stories',
            'edit_success_stories',
            'delete_success_stories',
            'manage_blogs',
            'view_blogs',
            'edit_blogs',
            'delete_blogs', // Keep this for super admin only
            'manage_resources',
            'view_resources',
            'edit_resources',
            'delete_resources',
            'manage_courses',
            'view_courses',
            'edit_courses',
            'delete_courses',
            'manage_about_us',
            'view_about_us',
            'edit_about_us',
            'delete_about_us',
            'manage_privacy_policy',
            'view_privacy_policy',
            'edit_privacy_policy',
            'delete_privacy_policy',
            'manage_basic_setting',
            'view_basic_setting',
            'edit_basic_setting',
            'delete_basic_setting',
            'settings',
            'view_settings',
            'edit_settings',
            'delete_settings',
            'manage_meta_tags',
            'view_meta_tags',
            'edit_meta_tags',
            'delete_meta_tags',
            'manage_roles_and_permission',
            'view_roles_and_permission',
            'edit_roles_and_permission',
            'delete_roles_and_permission',
            'create_interviews',
            'create_business_ideas',
            'create_business_news',
            'create_categories',
            'create_courses',
            'create_resources',
            'create_subcategories',
            'create_success_stories',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user = Role::firstOrCreate(['name' => 'user']); // Add this line


        // Super Admin gets all permissions
        $superAdmin->givePermissionTo(Permission::all());

        // Admin gets selected permissions
        $admin->givePermissionTo([
            'view_dashboard',
            'manage_categories',
            'manage_subcategories',
            'manage_interviews',
            'manage_business_ideas',
            'manage_business_news',
            'manage_success_stories',
            'view_blogs', // Admin can view blogs
            'edit_blogs', // Admin can edit blogs
        ]);
    }
}
