<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $menu_starter = [
            ['title'=>'About','url'=>'/page/about'],
            ['title'=>'Services','url'=>'/page/services'],
            ['title'=>'Contact','url'=>'/page/contact'],
        ];
        foreach ($menu_starter as $ms) {
            DB::table('menus')->insert([
                'title'=>$ms['title'],
                'url'=>$ms['url']
            ]);
        }
        
    }
}
