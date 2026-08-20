<?php
namespace Database\Factories; use App\Models\BreakingNews; use Illuminate\Database\Eloquent\Factories\Factory;
class BreakingNewsFactory extends Factory { protected $model=BreakingNews::class; public function definition():array{return ['title'=>$this->faker->sentence(),'is_active'=>true,'display_order'=>0];} }
