<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Medicos - SP MEDICAL GROUP</title>
    <style>
        /* Estilos mais sóbrios para o PDF */
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f2f2f2; text-align: left; }
        th, td { padding: 8px; border: 1px solid #ddd; }
        .logo { text-align: center; margin-bottom: 20px; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="logo">
        <h1>SP MEDICAL GROUP</h1>
    </div>
    
    <h2>Relatório de Médicos</h2>
    
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>CRM</th>
                <th>Email</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicos as $medico)
                <tr>
                    <td>{{ $medico->nome }}</td>
                    <td>{{ $medico->crm }}</td>
                    <td>{{ $medico->email }}</td>
                    <td>
                        @if($medico->foto)
                            <img src="{{ storage_path('app/public/' . $medico->foto) }}" width="40">
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Gerado em: {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>