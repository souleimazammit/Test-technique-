<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse; // <-- ajouté
use Symfony\Component\Routing\Annotation\Route;
use App\Service\ExcelImporter;

class ImportController extends AbstractController
{
    #[Route('/api/import/excel', methods: ['POST'])]
    public function import(Request $request, ExcelImporter $importer): JsonResponse
    {
        $file = $request->files->get('file');
    
        if (!$file) {
            return $this->json(['error' => 'Fichier manquant'], 400);
        }
    
        if (!in_array($file->getClientOriginalExtension(), ['xls', 'xlsx'])) {
            return $this->json(['error' => 'Format invalide'], 400);
        }
    
        $count = $importer->importGroupe($file->getPathname());
    
        return $this->json([
            'status' => 'success',
            'imported_rows' => $count
        ]);
    }
}
