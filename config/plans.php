<?php
return [
  'periods' => ['monthly' => 1, 'yearly' => 12], // months
  'free'    => ['name'=>'Particulier','price'=>0],
  'pro'     => [
    'name'=>'Pro Artisan / PME',
    'monthly'=>199,     // MAD
    'yearly' =>1990,    // MAD (≈ 2 mois off)
    'perks'  => ['profil pro','demandes qualifiées','tableau de bord','chat client'],
  ],
  'premium' => [
    'name'=>'Premium Recommandé',
    'monthly'=>399,
    'yearly' =>3990,
    'perks'  => ['tout Pro','mise en avant','badge recommandé','support prioritaire'],
    'recommend_rules' => ['min_avg'=>4.0,'min_reviews'=>3], // pour le badge/exposition
  ],
];
