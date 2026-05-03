<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Todo;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $category=Category::firstOrCreate(['name'=>'家事']);
        Todo::firstOrCreate([
            'category_id'=>$category->id,
            'content'=>'買い物に行く'
        ]);
        Todo::firstOrCreate([
            'category_id'=>$category->id,
            'content'=>'洗濯をする'
        ]);

        $category=Category::firstOrCreate(['name'=>'娯楽']);
        Todo::firstOrCreate([
            'category_id'=>$category->id,
            'content'=>'映画を見る'
        ]);
        Todo::firstOrCreate([
            'category_id'=>$category->id,
            'content'=>'ゲームをする'
        ]);

        $category=Category::firstOrCreate(['name'=>'趣味']);
        Todo::firstOrCreate([
            'category_id'=>$category->id,
            'content'=>'ジョギングをする'
        ]);
        Todo::firstOrCreate([
            'category_id'=>$category->id,
            'content'=>'山登りに行く'
        ]);
    }
}
