<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;
use App\Models\Service;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
 public function run(): void {
  $adminPassword=config('admin.password');
  if(!is_string($adminPassword)||strlen($adminPassword)<12){
   throw new \RuntimeException('Set ADMIN_PASSWORD in .env to at least 12 characters before seeding.');
  }
  User::updateOrCreate(['email'=>config('admin.email')], [
   'name'=>config('admin.name'),
   'username'=>config('admin.username'),
   'role'=>'admin',
   'password'=>Hash::make($adminPassword),
  ]);
  foreach (['company_name'=>'Rental Forklift dan Crane Malang','whatsapp'=>'6281234567890','phone'=>'(0341) 000000','email'=>'info@rentalforkliftmalang.com','address'=>'Malang, Jawa Timur','maps_embed'=>''] as $key=>$value) Setting::firstOrCreate(['key'=>$key],['value'=>$value]);
  foreach ([
   ['Rental Forklift','Sewa forklift untuk kebutuhan pergudangan, proyek, dan industri.','Forklift tersedia sesuai kebutuhan proyek.'],
   ['Rental Crane','Layanan rental crane untuk membantu proses pengangkatan material proyek.','Hubungi kami untuk konsultasi kapasitas dan kebutuhan crane.'],
   ['Rental Mobile Crane','Pilihan mobile crane untuk kebutuhan pengangkatan di berbagai lokasi.','Ketersediaan unit dan operator dikonfirmasi saat pemesanan.'],
   ['Rental Truck Crane','Layanan truck crane untuk kebutuhan pemindahan dan pengangkatan barang.','Hubungi tim kami untuk informasi unit.']
  ] as $item) Service::firstOrCreate(['slug'=>Str::slug($item[0])], ['title'=>$item[0],'excerpt'=>$item[1],'description'=>$item[2],'price_label'=>'Hubungi kami','is_published'=>true]);
 }
}
