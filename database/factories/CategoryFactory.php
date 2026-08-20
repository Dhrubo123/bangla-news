<?php
namespace Database\Factories; use App\Models\Category; use Illuminate\Database\Eloquent\Factories\Factory; use Illuminate\Support\Str;
class CategoryFactory extends Factory { protected $model=Category::class; public function definition():array{$name=$this->faker->unique()->words(2,true);return ['name_bn'=>$name,'name_en'=>Str::title($name),'slug'=>Str::slug($name).'-'.$this->faker->unique()->numberBetween(1,9999),'is_active'=>true,'show_in_menu'=>true,'menu_order'=>0];} }
