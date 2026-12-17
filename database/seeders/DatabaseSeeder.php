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
  User::updateOrCreate(['email'=>env('ADMIN_EMAIL', 'admin@example.com')], [
   'name'=>env('ADMIN_NAME', 'Administrator'),
   'username'=>env('ADMIN_USERNAME', 'admin'),
   'role'=>'admin',
   'password'=>Hash::make(env('ADMIN_PASSWORD', 'change-me-now')),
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
