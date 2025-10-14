<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $content = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus finibus semper rhoncus. Praesent sit amet pretium dolor. Donec nisl leo, gravida in dapibus quis, gravida a magna. Quisque id quam feugiat, pulvinar lacus sit amet, posuere leo. In at augue aliquam, feugiat dui nec, aliquam mauris. Praesent fringilla leo ut justo laoreet dapibus. Praesent tincidunt lacus sed diam vehicula, ac pharetra nunc aliquam. Praesent rutrum tortor vitae quam ornare interdum. Pellentesque elementum vitae lorem nec volutpat. Cras eget pretium quam.
Vivamus ac elit at sapien dictum porta. In hac habitasse platea dictumst. Morbi volutpat ligula dapibus imperdiet condimentum. Ut nec turpis ac justo mollis consectetur. Morbi malesuada enim faucibus nisi ultricies bibendum. Aenean condimentum non velit quis tristique. Aenean consequat lacus tortor, et sagittis nunc rhoncus eu. Nunc magna enim, vehicula a semper at, venenatis in leo. Vivamus sit amet tortor sed sapien efficitur pellentesque tempus ut nulla. Sed sed tortor in libero euismod molestie eu vitae quam. Donec tristique ligula sit amet iaculis feugiat.";
        $title_number = ['first', 'second','third','fourth','fifth','sixth','seventh','eighth', 'Ninth', 'Tenth', 'Eleventh', 'Twelfth', 'Thirteenth', 'Fourteenth', 'Fifteenth'];
        foreach ($title_number as $value) {
            DB::table('posts')->insert([
                'title' => ucfirst($value).' Post from Me',
                'content' => $content,
                'user_id'=>'1',
                'category_id'=>rand(1,3),
                'created_at' => date('Y-m-d h:i:s'),
                'updated_at' => date('Y-m-d h:i:s'),
                ]);
        }
        
    }
}
