<?php
namespace App\Policies; use App\Models\Category; use App\Models\User;
class CategoryPolicy { public function before(User $user,string $ability):?bool{return $user->hasRole('Super Admin')?true:null;} public function viewAny(User $user):bool{return $user->hasAnyRole(['Editor','Reporter','Viewer']);} public function create(User $user):bool{return $user->hasRole('Editor');} public function update(User $user,Category $category):bool{return $user->hasRole('Editor');} public function delete(User $user,Category $category):bool{return $user->hasRole('Editor');} }
