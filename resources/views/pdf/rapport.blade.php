<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport de {{ $utilisateur->prenom ?? $utilisateur->first_name }} {{ $utilisateur->nom ?? $utilisateur->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { width: 80px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #2563eb; }
        .subtitle { color: #6b7280; margin: 5px 0; }
        .section { margin: 20px 0; }
        .section-title { font-size: 18px; font-weight: bold; border-bottom: 2px solid #2563eb; padding-bottom: 5px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f1f5f9; }
        .status { padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .status-à-temps { background-color: #d1fae5; color: #059669; }
        .status-retard { background-color: #fee2e2; color: #dc2626; }
        .type { padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .type-entrée { background-color: #dbeafe; color: #1e40af; }
        .type-sortie { background-color: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Rapport de Présence</div>
        <div class="subtitle">
            {{ $utilisateur->prenom ?? $utilisateur->first_name }} {{ $utilisateur->nom ?? $utilisateur->name }}
        </div>
        <div class="subtitle">{{ $utilisateur->email }}</div>
        <div class="subtitle">Période : {{ $dateDebut }} au {{ $dateFin }}</div>
    </div>

    <div class="section">
        <div class="section-title">Pointages</div>
        <table>
            <thead>
                <tr>
                    <th>Date/Heure</th>
                    <th>Type</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pointages as $p)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($p->horaire)->format('d/m/Y H:i') }}</td>
                        <td><span class="type type-{{ $p->type_evenement }}"> {{ ucfirst($p->type_evenement) }} </span></td>
                        <td><span class="status status-{{ $p->statut === 'à temps' ? 'à-temps' : 'retard' }}"> {{ ucfirst($p->statut) }} </span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Absences</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Motif</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absences as $a)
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