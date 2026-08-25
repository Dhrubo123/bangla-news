<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
class CategoryRequest extends FormRequest { public function authorize(): bool{return $this->user()->hasAnyRole(['Super Admin','Editor']);} public function rules(): array { return ['name_bn'=>['required','string','max:120'],'name_en'=>['nullable','string','max:120'],'slug'=>['required','alpha_dash','max:120',Rule::unique('categories','slug')->ignore($this->category)],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:5120'],'remove_image'=>['nullable','boolean'],'parent_id'=>['nullable','exists:categories,id'],'is_active'=>['boolean'],'show_in_menu'=>['boolean'],'menu_order'=>['required','integer','min:0']]; } }
