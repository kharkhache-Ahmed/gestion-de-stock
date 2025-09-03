<?php

namespace App\Exports;

use App\Models\Article;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArticleExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
{
    $articles = Article::with(['marche', 'entrees.localisation', 'sorties.localisation', 'sorties.employee'])->get();

    $exportData = [];

    foreach ($articles as $article) {
        $hasEntree = $article->entrees->isNotEmpty();
        $hasSortie = $article->sorties->isNotEmpty();

        // Entrées
        if ($hasEntree) {
            foreach ($article->entrees as $entree) {
                $exportData[] = [
                    'Nom Article'   => $article->nom,
                    'Référence'     => $article->reference,
                    'Marché'        => $article->marche->nom ?? 'N/A',
                    'Quantité'      => $entree->quantite_reçue ?? '',
                    'Type'          => 'Entrée',
                    'Localisation'  => $entree->localisation->nom ?? 'N/A',
                    'Employé'       => '-', // Not applicable
                ];
            }
        }

        // Sorties
        if ($hasSortie) {
            foreach ($article->sorties as $sortie) {
                $exportData[] = [
                    'Nom Article'   => $article->nom,
                    'Référence'     => $article->reference,
                    'Marché'        => $article->marche->nom ?? 'N/A',
                    'Quantité'      => $sortie->quantite_envoyee ?? '',
                    'Type'          => 'Sortie',
                    'Localisation'  => $sortie->localisation->nom ?? 'N/A',
                    'Employé'       => $sortie->employee->nom ?? 'N/A',
                ];
            }
        }

        // No entree or sortie
        if (!$hasEntree && !$hasSortie) {
            $exportData[] = [
                'Nom Article'   => $article->nom,
                'Référence'     => $article->reference,
                'Marché'        => $article->marche->nom ?? 'N/A',
                'Quantité'      => '-',
                'Type'          => 'Pas entrée',
                'Localisation'  => '-',
                'Employé'       => '-',
            ];
        }
    }

    return collect($exportData);
}



    public function headings(): array
    {
        return [
            'Nom Article',
            'Référence',
            'Marché',
            'Quantité',
            'Type',
            'Localisation',
            'Employé',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Bold the first row (headings)
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
