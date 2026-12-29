<?php

namespace Database\Seeders;

use App\Models\Analyse;
use App\Models\DemandeAnalyse;
use App\Models\DetailDemande;
use App\Models\Facture;
use App\Models\Medecin;
use App\Models\Paiement;
use App\Models\Patient;
use App\Models\Prelevement;
use App\Models\Resultat;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $patient1 = Patient::create([
            'nom' => 'Benali',
            'prenom' => 'Youssef',
            'date_naissance' => '1995-04-12',
            'sexe' => 'M',
            'telephone' => '0612345678',
            'email' => 'youssef.benali@example.com',
            'adresse' => 'Avenue Mohammed V, Rabat',
        ]);

        $patient2 = Patient::create([
            'nom' => 'El Amrani',
            'prenom' => 'Salma',
            'date_naissance' => '2001-09-25',
            'sexe' => 'F',
            'telephone' => '0698765432',
            'email' => 'salma.elamrani@example.com',
            'adresse' => 'Quartier Agdal, Rabat',
        ]);

        $medecin1 = Medecin::create([
            'nom' => 'Tazi',
            'prenom' => 'Karim',
            'specialite' => 'Medecine generale',
            'telephone' => '0537112233',
            'email' => 'dr.tazi@example.com',
        ]);

        $medecin2 = Medecin::create([
            'nom' => 'Idrissi',
            'prenom' => 'Nadia',
            'specialite' => 'Endocrinologie',
            'telephone' => '0537445566',
            'email' => 'dr.idrissi@example.com',
        ]);

        $nfs = Analyse::create([
            'libelle' => 'NFS (Numeration Formule Sanguine)',
            'description' => 'Controle complet des globules rouges, blancs et plaquettes.',
            'prix' => 120.00,
            'delai_resultat' => '24h',
        ]);

        $glycemie = Analyse::create([
            'libelle' => 'Glycemie a jeun',
            'description' => 'Mesure du taux de sucre dans le sang.',
            'prix' => 60.00,
            'delai_resultat' => '12h',
        ]);

        $tsh = Analyse::create([
            'libelle' => 'TSH',
            'description' => 'Bilan thyroidien de base.',
            'prix' => 180.00,
            'delai_resultat' => '48h',
        ]);

        $demande1 = DemandeAnalyse::create([
            'date_demande' => '2026-12-28',
            'statut' => 'Terminee',
            'id_patient' => $patient1->id_patient,
            'id_medecin' => $medecin1->id_medecin,
        ]);

        $detail1 = DetailDemande::create([
            'statut' => 'Termine',
            'id_demande' => $demande1->id_demande,
            'id_analyse' => $nfs->id_analyse,
        ]);

        $detail2 = DetailDemande::create([
            'statut' => 'Termine',
            'id_demande' => $demande1->id_demande,
            'id_analyse' => $glycemie->id_analyse,
        ]);

        Prelevement::create([
            'date_prelevement' => '2026-12-28 09:00:00',
            'type_echantillon' => 'Sang EDTA',
            'statut' => 'Effectue',
            'id_detail' => $detail1->id_detail,
        ]);

        Prelevement::create([
            'date_prelevement' => '2026-12-28 09:05:00',
            'type_echantillon' => 'Sang fluorure',
            'statut' => 'Effectue',
            'id_detail' => $detail2->id_detail,
        ]);

        Resultat::create([
            'valeur' => '14.2',
            'unite' => 'g/dL',
            'valeur_reference' => '13.0 - 17.0',
            'date_resultat' => '2026-12-29 08:30:00',
            'observation' => 'Hemoglobine dans la norme.',
            'id_detail' => $detail1->id_detail,
        ]);

        Resultat::create([
            'valeur' => '0.92',
            'unite' => 'g/L',
            'valeur_reference' => '0.70 - 1.10',
            'date_resultat' => '2026-12-29 08:40:00',
            'observation' => 'Resultat normal.',
            'id_detail' => $detail2->id_detail,
        ]);

        $facture1 = Facture::create([
            'date_facture' => '2026-12-28',
            'montant_total' => 180.00,
            'statut_paiement' => 'Payee',
            'id_demande' => $demande1->id_demande,
        ]);

        Paiement::create([
            'montant' => 180.00,
            'date_paiement' => '2026-12-28',
            'mode_paiement' => 'Especes',
            'id_facture' => $facture1->id_facture,
        ]);

        $demande2 = DemandeAnalyse::create([
            'date_demande' => '2026-12-29',
            'statut' => 'En cours',
            'id_patient' => $patient2->id_patient,
            'id_medecin' => $medecin2->id_medecin,
        ]);

        DetailDemande::create([
            'statut' => 'En attente',
            'id_demande' => $demande2->id_demande,
            'id_analyse' => $tsh->id_analyse,
        ]);

        Facture::create([
            'date_facture' => '2026-12-29',
            'montant_total' => 180.00,
            'statut_paiement' => 'Non payee',
            'id_demande' => $demande2->id_demande,
        ]);
    }
}