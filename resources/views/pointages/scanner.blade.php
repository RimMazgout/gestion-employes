@extends('layouts.app')

@section('title', 'Scanner QR')
@section('page-title', 'Scanner un employé')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <div id="reader" style="width: 100%;"></div>
    <div class="mt-6">
        <h3 class="text-lg font-semibold mb-2">Dernier pointage enregistré</h3>
        <table class="min-w-full table-auto border border-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">ID Employé</th>
                    <th class="px-4 py-2">Type Événement</th>
                    <th class="px-4 py-2">Horaire</th>
                    <th class="px-4 py-2">Statut</th>
                </tr>
            </thead>
            <tbody id="pointage-table-body">
                <!-- Ligne dynamique JS -->
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function afficherDansTableau(pointage) {
        const tbody = document.getElementById("pointage-table-body");
        tbody.innerHTML = `
            <tr class="text-center">
                <td class="px-4 py-2">${pointage.id_user}</td>
                <td class="px-4 py-2">${pointage.type_evenement}</td>
                <td class="px-4 py-2">${pointage.horaire}</td>
                <td class="px-4 py-2">${pointage.statut}</td>
            </tr>
        `;
    }

    function enregistrerPointage(idUser) {
        fetch("{{ route('pointages.checkin') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id_user: idUser })
        })
        .then(res => res.json())
        .then(data => {
            if (data.pointage) {
                afficherDansTableau(data.pointage);
            } else {
                alert("Erreur: " + (data.message || "Échec du pointage"));
            }
        })
        .catch(err => console.error(err));
    }

    const html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        qrMessage => {
            html5QrCode.stop(); // Pour éviter les doublons
            const id = qrMessage.match(/\d+/);
            if (id) enregistrerPointage(id[0]);
        },
        error => {}
    );
</script>
@endpush
