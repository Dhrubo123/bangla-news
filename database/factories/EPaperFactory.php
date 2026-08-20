<?php
namespace Database\Factories; use App\Models\EPaper; use Illuminate\Database\Eloquent\Factories\Factory;
class EPaperFactory extends Factory { protected $model=EPaper::class; public function definition():array{return ['title'=>$this->faker->sentence(3),'cover_image'=>'epapers/cover.jpg','pdf_file'=>'epapers/issue.pdf','publication_date'=>today(),'is_active'=>true];} }
