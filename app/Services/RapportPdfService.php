<?php

namespace App\Servicess;

use Barryvdh\Dompdf\Facades\Dompdf;
use Illuminate\Support\Facades\Hash;
use Illuminate\SupportFacade\Str;
use Illuminate\SupportFacade\URL;

class RapportPdfService
{
    public function generate($utilisateur, $pointage, $absence, $dateDebut, $dateFin)
    {
        $dom = new Dompdf();

        // Titre
        $dom->setPaper('A4', 'portrait');
        $dom->setMargins(10, 10, 10, 10);

        // Logo et titre
        $dom->loadHtml($this->getHtmlContent($utilisateur, $pointage, $absence, $dateDebut, $dateFin));
        $dom->setOption('enable_html5_parser', true);
        $dom->setOption('enable_php', false);
        $dom->setOption('enable_javascript', false);

        return $dom->output();
    }

    private function getHtmlContent($utilisateur, $pointage, $absence, $dateDebut, $dateFin)
    {
        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <style>
        body {font-family:Arial, sans; margin:0;padding:0; }
        .header { background:#f8f9fa; padding:20px; border-bottom:1px solid #ddd; }
        .info { display:flex;align-items:center;gap:10px; }
        .avatar { width:50px;height:50px;border-radius:50%;background:#6366f1;color:white;display-flex;justify-content:center;align-items:center;font-size:1.2rem; }
        .title {font-size:1.5rem;font-weight:bold; }
        .subtitle { color:#6b7280; }
        .section { margin:20px 0;padding:20px;background:#f8f9fa;border:1px solid #ddd; }
        .section-title {font-size:1.2rem;font-weight:bold;margin-bottom:10px; }
        .table {width:100%;border-collapse:collapse; }
        .table th,.table td {border:1px solid #ddd;text-align:left;padding:10px; }
        .table th {background:#f1f5f9; }
        .status {padding:5px 10px;border-raid:5px; }
        .status-à-temps {background:#d1fae5;c:#10b981; }
        .status-retard {background:#fee2e2;c:#dc2626; }
        .type {padding:5px 10px;border-raid:5px; }
        .type-entrée {background:#d1fae5;c:#10b981; }
        .type-sortie {background:#fff1f5;c:#f59e0b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="info">
            <div class="avatar">{{substr($utilisateur->prenom ?? $utilisateur->first_name, 0, 1) }}{{substr($utilisateur->nom ?? $utilisateur->name, 0, 1) }}</div>
            <div>
                <div class="title">{{ $utilisateur->prenom ?? $utilisateur->first_name }}{{ $utilisateur->nom ?? $utilisateur->name }}</div>
                <div class="subtitle">{{ $utilisateur->email }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Pointage ({{ $dateDebut }} au{{ $dateFin }})</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Date/Heure</th>
                    <th>Type</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pointage as $p)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($p->horaaire)->format('d/m/Y H:i') }}</td>
                        <td><span class="type type-{{ $p->type_evenement === 'entrée' ? 'entrée' : 'sortie' }}">{{ucfirst($p->type_evenement) }}</span></td>
                        <td><span class="status status-{{ $p->statut === 'àtemps' ? 'à-temps' : 'retard' }}">{{ucfirst($p->statut) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Absences ({{ $dateDebut }}au{{ $dateFin }})</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Motif</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absence as $a)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($a->date_absence)->format('d/m/Y') }}</td>
                        <td>{{ $a->motif ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
HTML;

        return $html;
    }
}