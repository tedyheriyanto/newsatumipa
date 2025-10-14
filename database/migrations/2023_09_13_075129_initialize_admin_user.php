<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;



return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        User::insert([
            [
                'id' => 1,
                'name' => 'The Admin',
                'email' => 'theadmin@gmail.com',
                'password' => Hash::make('JbT8gQc0kvIQ4M3WAhG0yRHOSQN7JvGf'),
            ],
            [
                'id' => 2,
                'name' => 'The Author',
                'email' => 'theauthor@gmail.com',
                'password' => Hash::make('SPWIpFH5WsBGC6bnt565zjptUeUBDhxe'),
            ]
        ]);
        $admin = User::find(1);
        $adminRole = Role::where('name', 'superadministrator')->first();
        $admin->addRole($adminRole);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
