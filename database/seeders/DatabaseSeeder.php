<?php
namespace Database\Seeders;
use App\Models\AgeGroup; use App\Models\User; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder { public function run(): void { User::firstOrCreate(['email'=>'admin@elitebalifootball.com'],['name'=>'Administrator EBF','password'=>Hash::make('password')]); foreach([['U-8',6,8],['U-10',9,10],['U-12',11,12],['U-14',13,14],['U-16',15,16]] as [$name,$min,$max]) AgeGroup::firstOrCreate(['name'=>$name],['min_age'=>$min,'max_age'=>$max,'monthly_fee'=>150000,'is_active'=>true]); } }
