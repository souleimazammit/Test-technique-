<?php

namespace App\Service;

use App\Entity\Groupe;
use App\Entity\Salle;
use App\Entity\Concert;
use Doctrine\ORM\EntityManagerInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelImporter
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function importGroupe(string $filePath): int
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $count = 0;

        $this->em->beginTransaction();

        try {
            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // ignore header

                // Récupérer les colonnes avec sécurité
                $nomGroupe     = $row[0] ?? 'Inconnu';
                $origine       = $row[1] ?? '';
                $villeGroupe   = $row[2] ?? '';
                $courant       = $row[3] ?? '';
                $nomSalle      = $row[4] ?? 'Inconnue';
                $villeSalle    = $row[5] ?? 'Inconnue';
                $capacite      = isset($row[6]) ? (int)$row[6] : 0;
                $dateConcert   = $row[7] ?? null;

                // ---- GROUPE ----
                $groupe = $this->em->getRepository(Groupe::class)
                    ->findOneBy(['nom' => $nomGroupe]);

                if (!$groupe) {
                    $groupe = new Groupe();
                    $groupe->setNom($nomGroupe);
                    $groupe->setOrigine($origine);
                    $groupe->setVille($villeGroupe);
                    $groupe->setCourantMusical($courant);
                    $this->em->persist($groupe);
                }

                // ---- SALLE ----
                $salle = $this->em->getRepository(Salle::class)
                    ->findOneBy(['nom' => $nomSalle, 'ville' => $villeSalle]);

                if (!$salle) {
                    $salle = new Salle();
                    $salle->setNom($nomSalle);
                    $salle->setVille($villeSalle);
                    $salle->setCapacite($capacite);
                    $this->em->persist($salle);
                }

                // ---- CONCERT ----
                $concert = new Concert();
                $concert->setSalle($salle);
                $concert->addGroupe($groupe);

                // Gestion sécurisée de la date
                if (!empty($dateConcert)) {
                    try {
                        $concert->setDateConcert(new \DateTime($dateConcert));
                    } catch (\Exception $e) {
                        // Date invalide → utiliser la date actuelle
                        $concert->setDateConcert(new \DateTime());
                    }
                } else {
                    $concert->setDateConcert(new \DateTime());
                }

                $this->em->persist($concert);

                $count++;
            }

            $this->em->flush();
            $this->em->commit();

        } catch (\Exception $e) {
            $this->em->rollback();
            throw $e;
        }

        return $count;
    }
}
