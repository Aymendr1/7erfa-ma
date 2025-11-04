<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('faqs')->insert([
            [
                'question' => 'Comment réserver un artisan ?',
                'answer'   => "Choisissez un service et une ville, cliquez « Rechercher », puis utilisez « Demander un devis » sur la fiche artisan.",
                'aliases'  => json_encode(['réserver','rdv','rendez-vous','booking']),
                'tags'     => 'reservation,rdv',
            ],
            [
                'question' => 'Comment se passe le paiement ?',
                'answer'   => "Le paiement se fait directement avec l’artisan (cash/accord convenu). 7erfa ne facture pas le client.",
                'aliases'  => json_encode(['payer','prix','cout','price','payment']),
                'tags'     => 'paiement,price',
            ],
   ]);
}
}