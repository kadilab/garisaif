<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin GARI SAFI',
            'email' => 'admin@garisafi.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Services
        $services = [
            [
                'name' => 'Nettoyage Voiture',
                'slug' => 'nettoyage-voiture',
                'icon' => 'fas fa-car',
                'short_description' => 'Nettoyage complet de votre véhicule : extérieur, intérieur, moteur, aspirateur sec et humide.',
                'description' => "Notre service de nettoyage automobile comprend :\n\n• Lavage extérieur complet avec shampooing professionnel\n• Nettoyage intérieur approfondi (sièges, tableau de bord, vitres)\n• Nettoyage du moteur avec produits adaptés\n• Aspiration sèche et humide de l'habitacle\n• Traitement des plastiques et caoutchoucs\n• Désodorisation de l'intérieur\n\nVotre voiture retrouvera son éclat d'origine !",
                'sort_order' => 1,
            ],
            [
                'name' => 'Nettoyage Canapé',
                'slug' => 'nettoyage-canape',
                'icon' => 'fas fa-couch',
                'short_description' => 'Redonnez vie à vos canapés avec notre nettoyage en profondeur professionnel.',
                'description' => "Service de nettoyage professionnel pour canapés :\n\n• Nettoyage en profondeur des tissus et cuirs\n• Élimination des taches tenaces\n• Traitement anti-acariens\n• Désodorisation\n• Séchage rapide\n• Protection du tissu après nettoyage\n\nNos techniciens utilisent des équipements professionnels pour un résultat impeccable.",
                'sort_order' => 2,
            ],
            [
                'name' => 'Nettoyage Tapis',
                'slug' => 'nettoyage-tapis',
                'icon' => 'fas fa-rug',
                'short_description' => 'Nettoyage professionnel de tapis de toutes tailles et matières.',
                'description' => "Service de nettoyage de tapis :\n\n• Nettoyage de tous types de tapis (laine, synthétique, soie)\n• Traitement des taches profondes\n• Nettoyage à la vapeur\n• Élimination des odeurs\n• Dépoussiérage en profondeur\n• Traitement anti-allergènes\n\nVos tapis retrouveront leurs couleurs et leur fraîcheur d'origine.",
                'sort_order' => 3,
            ],
            [
                'name' => 'Nettoyage Maison',
                'slug' => 'nettoyage-maison',
                'icon' => 'fas fa-home',
                'short_description' => 'Nettoyage complet de votre maison par des professionnels expérimentés.',
                'description' => "Service de nettoyage de maison complet :\n\n• Nettoyage de toutes les pièces\n• Lavage des sols et carrelages\n• Nettoyage des vitres et miroirs\n• Dépoussiérage de tous les meubles\n• Nettoyage de la cuisine et salle de bain\n• Désinfection des surfaces\n\nProfitez d'une maison propre et saine sans effort.",
                'sort_order' => 4,
            ],
            [
                'name' => 'Nettoyage Appartement',
                'slug' => 'nettoyage-appartement',
                'icon' => 'fas fa-building',
                'short_description' => 'Service de nettoyage complet pour appartements, idéal pour les déménagements.',
                'description' => "Service de nettoyage d'appartement :\n\n• Nettoyage complet avant/après déménagement\n• Nettoyage de toutes les pièces\n• Nettoyage de la cuisine (four, réfrigérateur, plaques)\n• Nettoyage des sanitaires\n• Lavage des sols et vitres\n• Désinfection complète\n\nIdéal pour les états des lieux ou pour un grand ménage de printemps.",
                'sort_order' => 5,
            ],
            [
                'name' => 'Nettoyage Meubles',
                'slug' => 'nettoyage-meubles',
                'icon' => 'fas fa-chair',
                'short_description' => 'Nettoyage et entretien de tous types de meubles (bois, tissu, cuir).',
                'description' => "Service de nettoyage de meubles :\n\n• Nettoyage de meubles en bois, tissu et cuir\n• Traitement et polish du bois\n• Nettoyage des meubles rembourrés\n• Élimination des taches\n• Protection et traitement après nettoyage\n• Restauration de l'éclat d'origine\n\nProlongez la durée de vie de vos meubles avec notre entretien professionnel.",
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Settings
        $settings = [
            'site_name' => 'GARI SAFI',
            'site_description' => 'Entreprise professionnelle de nettoyage - Voitures, Maisons, Canapés, Tapis, Meubles et Appartements',
            'phone' => '+243 XXX XXX XXX',
            'email' => 'contact@garisafi.com',
            'address' => 'Lubumbashi, RD Congo',
            'whatsapp' => '+243XXXXXXXXX',
            'facebook' => '',
            'instagram' => '',
            'tiktok' => '',
            'primary_color' => '#0d6efd',
            'secondary_color' => '#198754',
            'dark_color' => '#1a237e',
            'hero_badge' => 'Entreprise professionnelle de nettoyage',
            'hero_title' => "Votre espace mérite d'être impeccable",
            'hero_subtitle' => 'GARI SAFI offre des services de nettoyage professionnel pour voitures, maisons, appartements, canapés, tapis et meubles. Nous venons chez vous ou vous venez chez nous !',
            'guarantee_title' => 'Résultat garanti',
            'guarantee_text' => 'Satisfaction complète ou nous revenons gratuitement !',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
