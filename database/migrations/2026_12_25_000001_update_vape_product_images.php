<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->where('slug', 'like', 'geek-vape-pack-%')
            ->update(['image' => 'https://klops.fr/24391-super_large/kit-force-geekvape-pod-3200mah-80w-polyvalent-mtl-rdl-dl.jpg']);

        DB::table('products')
            ->where(function ($query) {
                $query->where('slug', 'like', 'jnr-pack-20mg-%')
                    ->orWhere('slug', 'like', 'jnr-pack-10mg-%');
            })
            ->update(['image' => 'https://cdn.jnr-vape.net/2026/03/JNR-FALCON-X-18000-puffs.jpg']);

        DB::table('products')
            ->where(function ($query) {
                $query->where('slug', 'like', 'recharge-jnr-20mg-%')
                    ->orWhere('slug', 'like', 'recharge-jnr-10mg-%');
            })
            ->update(['image' => 'https://www.promoliquide.fr/modules/ph_simpleblog/featured/73.png']);
    }

    public function down(): void
    {
        DB::table('products')
            ->where(function ($query) {
                $query->where('slug', 'like', 'geek-vape-pack-%')
                    ->orWhere('slug', 'like', 'jnr-pack-20mg-%')
                    ->orWhere('slug', 'like', 'jnr-pack-10mg-%')
                    ->orWhere('slug', 'like', 'recharge-jnr-20mg-%')
                    ->orWhere('slug', 'like', 'recharge-jnr-10mg-%');
            })
            ->update(['image' => null]);
    }
};
