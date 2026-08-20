<?php
namespace Database\Factories; use App\Models\Advertisement; use Illuminate\Database\Eloquent\Factories\Factory;
class AdvertisementFactory extends Factory { protected $model=Advertisement::class; public function definition():array{return ['title'=>$this->faker->sentence(2),'placement'=>'sidebar','image'=>'ads/sample.jpg','is_active'=>true];} }
