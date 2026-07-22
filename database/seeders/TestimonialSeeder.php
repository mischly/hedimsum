<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Deri Lubiana',
                'avatar' => 'avatar1.jpg',
                'rating' => 5,
                'comment' => 'Gak nyangka banget dimsumnya bakal seenak ini! Dagingnya berr-benar berasa, padat, dan gak cuma banyak tepung doang. Chili oil-nya juga juara, pedas gurihnya pas banget. Fix bakalan jadi langganan buat stok di rumah!',
            ],
            [
                'name' => 'Aad M Yusuf',
                'avatar' => 'avatar2.jpg',
                'rating' => 4,
                'comment' => 'Pengiriman cepat dan pelayanannya mantap. Dimsumnya lembut, kulitnya nggak gampang pecah. Rasanya sudah pas, cuma buat saya yang pecinta pedas, porsi chili oil-nya kurang banyak dikit nih. Overall tetap enak buat nemenin lembur malam!',
            ],
            [
                'name' => 'Rizki Haruun',
                'avatar' => 'avatar3.jpg',
                'rating' => 4,
                'comment' => 'Dimsumnya juara, apalagi yang topping mentai-nya, creamy banget! Rasanya enak dan nagih. Cuma mungkin ukurannya bisa dibikin sedikit lebih besar lagi biar makin puas makannya, hehe. Tapi secara keseluruhan, ini oke banget!',
            ],
            [
                'name' => 'Abdusalam',
                'avatar' => 'avatar4.jpg',
                'rating' => 5,
                'comment' => 'Pas sampai masih hangat banget, kemasannya rapi dan bersih. Kelihatan banget kalau bahannya fresh dan premium. Seller-nya juga ramah banget pas ditanya-tanya. Recommended banget buat yang cari cemilan berkualitas!',
            ],
        ];

        foreach ($data as $t) {
            Testimonial::create($t);
        }
    }
}