<?php

// database/seeders/FoodDonationSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FoodDonation;
use App\Models\User;
use Carbon\Carbon;

class FoodDonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users by email (ID will be assigned sequentially: 1=admin, 2=santika, 3=sederhana, 4=mulia, 5=bakery)
        $santika = User::where('email', 'santika@hotel.com')->first();
        $sederhana = User::where('email', 'sederhana@resto.com')->first();
        $mulia = User::where('email', 'mulia@hotel.com')->first();
        $bakery = User::where('email', 'bakery@kemang.com')->first();

        $donations = [
            [
                'user_id' => $santika->id,
                'title' => 'Nasi Box Ayam Penyet Premium',
                'provider_name' => 'Hotel Santika Jakarta',
                'quantity' => 150,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(6),
                'location' => 'Jl. Sudirman No. 45, Jakarta Pusat, DKI Jakarta 10220',
                'notes' => 'Paket nasi box premium dengan menu ayam penyet yang masih dalam kondisi sangat baik dan higienis. Makanan ini merupakan sisa dari acara gathering perusahaan.',
            ],
            [
                'user_id' => $sederhana->id,
                'title' => 'Paket Makan Siang Nasi Goreng',
                'provider_name' => 'Restoran Sederhana',
                'quantity' => 80,
                'status' => 'In Transit',
                'image_url' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(8),
                'location' => 'Jl. Gatot Subroto No. 123, Jakarta Selatan, DKI Jakarta 12950',
                'notes' => 'Nasi goreng spesial dengan telur dan ayam. Dikemas higienis dan masih hangat.',
            ],
            [
                'user_id' => $mulia->id,
                'title' => 'Menu Catering Prasmanan',
                'provider_name' => 'Grand Ballroom Hotel Mulia',
                'quantity' => 200,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(7),
                'location' => 'Jl. Asia Afrika No. 8, Jakarta Pusat, DKI Jakarta 10270',
                'notes' => 'Surplus catering dari acara seminar internasional. Menu lengkap prasmanan dengan standar hotel bintang 5.',
            ],
            [
                'user_id' => $bakery->id,
                'title' => 'Roti & Pastry Segar',
                'provider_name' => 'Bakery House Kemang',
                'quantity' => 120,
                'status' => 'Distributed',
                'image_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&q=80',
                'expiry_time' => Carbon::now()->addDay(),
                'location' => 'Jl. Kemang Raya No. 12, Jakarta Selatan, DKI Jakarta 12730',
                'notes' => 'Aneka roti dan pastry segar yang belum terjual. Masih layak konsumsi hingga besok pagi.',
            ],
            [
                'user_id' => $santika->id,
                'title' => 'Paket Nasi Kotak Event',
                'provider_name' => 'Catering Boga Rasa',
                'quantity' => 300,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(9),
                'location' => 'Jl. TB Simatupang No. 88, Jakarta Selatan, DKI Jakarta 12520',
                'notes' => 'Surplus dari event corporate. Menu nasi kotak komplit dengan lauk, sayur, dan buah.',
            ],
            [
                'user_id' => $sederhana->id,
                'title' => 'Buah-buahan Segar',
                'provider_name' => 'Supermarket Fresh Mart',
                'quantity' => 50,
                'status' => 'In Transit',
                'image_url' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(20),
                'location' => 'Jl. Boulevard Raya No. 25, Kelapa Gading, Jakarta Utara 14240',
                'notes' => 'Buah-buahan segar yang mendekati expired date namun masih sangat layak konsumsi. Sudah disortir dengan baik.',
            ],
            [
                'user_id' => $mulia->id,
                'title' => 'Nasi Tumpeng Mini untuk Anak Yatim',
                'provider_name' => 'Dapur Nusantara',
                'quantity' => 45,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1516684732162-798a0062be99?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(5),
                'location' => 'Jl. Raya Condet No. 17, Jakarta Timur, DKI Jakarta 13560',
                'notes' => 'Tumpeng mini dengan lauk lengkap, cocok untuk acara anak-anak di panti asuhan.',
            ],
            [
                'user_id' => $bakery->id,
                'title' => 'Paket Sarapan Bubur Ayam',
                'provider_name' => 'Bubur Ayam Barito',
                'quantity' => 100,
                'status' => 'Distributed',
                'image_url' => 'https://images.unsplash.com/photo-1588137378633-dea1336ce1e2?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(4),
                'location' => 'Jl. Barito No. 52, Kebayoran Baru, Jakarta Selatan 12130',
                'notes' => 'Bubur ayam dengan topping lengkap. Sudah terdistribusi ke masyarakat sekitar.',
            ],
            [
                'user_id' => $santika->id,
                'title' => 'Paket Makan Soto Betawi',
                'provider_name' => 'Warung Soto H. Husein',
                'quantity' => 65,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1547928576-d2e1f8d3d33a?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(6),
                'location' => 'Jl. Raya Cilandak No. 33, Jakarta Selatan, DKI Jakarta 12430',
                'notes' => 'Soto Betawi dengan daging dan jeroan segar. Kuah masih panas dan siap disantap.',
            ],
            [
                'user_id' => $sederhana->id,
                'title' => 'Kue Tradisional Assorted Box',
                'provider_name' => 'Kue Mama Sarah',
                'quantity' => 90,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1587241321921-91a834d6d191?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(12),
                'location' => 'Jl. Melawai Raya No. 180, Kebayoran Baru, Jakarta Selatan 12160',
                'notes' => 'Aneka kue tradisional seperti klepon, lemper, risoles, dan pastel. Masih hangat dan enak.',
            ],
            [
                'user_id' => $mulia->id,
                'title' => 'Nasi Bungkus Gudeg Jogja',
                'provider_name' => 'RM Gudeg Yu Djum Jakarta',
                'quantity' => 75,
                'status' => 'In Transit',
                'image_url' => 'https://images.unsplash.com/photo-1512621425-94afb2fc5e0b?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(7),
                'location' => 'Jl. Cikini Raya No. 44, Menteng, Jakarta Pusat 10330',
                'notes' => 'Gudeg khas Jogja dengan ayam kampung dan telur. Porsi pas dan rasa otentik.',
            ],
            [
                'user_id' => $bakery->id,
                'title' => 'Paket Sandwich & Salad',
                'provider_name' => 'Healthy Bites Cafe',
                'quantity' => 55,
                'status' => 'Available',
                'image_url' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=800&q=80',
                'expiry_time' => Carbon::now()->addHours(10),
                'location' => 'Jl. SCBD Lot 28, Senayan, Jakarta Selatan 12190',
                'notes' => 'Sandwich dengan whole wheat bread dan salad segar. Cocok untuk menu sehat.',
            ],
        ];

        foreach ($donations as $donation) {
            FoodDonation::create($donation);
        }
    }
}
