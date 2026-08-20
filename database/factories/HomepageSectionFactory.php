<?php
namespace Database\Factories; use App\Models\HomepageSection; use Illuminate\Database\Eloquent\Factories\Factory;
class HomepageSectionFactory extends Factory { protected $model=HomepageSection::class; public function definition():array{return ['key'=>$this->faker->unique()->slug(),'title_bn'=>$this->faker->word(),'layout_variant'=>'featured_left_list_right','post_limit'=>5,'display_order'=>0,'is_active'=>true];} }
