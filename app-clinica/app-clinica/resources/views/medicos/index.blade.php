<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicos Cadastrados - SP MEDICAL GROUP</title>
    <style>
        .message { padding: 10px; margin: 10px 0; }
        .success { background: #dff0d8; color: #3c763d; }
        .error { background: #f2dede; color: #a94442; }
        .actions { margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>Medicos Cadastrados</h1>
    
    <!-- Mensagens de Status -->
    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif
    
    <!-- Área de Ações -->
    <div class="actions">
        <a href="{{ route('medicos.export.pdf') }}">Exportar PDF</a> |
        <a href="{{ route('medicos.export.csv') }}">Exportar CSV</a> |
        <a href="{{ route('medicos.create') }}">Novo Medico</a>
    </div>
    
    <!-- Tabela de Medicos -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CRM</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($medicos as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nome }}</td>
                    <td>{{ $p->crm }}</td>
                    <td>{{ $p->email }}</td>
                    <td>
                        @if($p->foto)
                            <img src="{{ asset('storage/' . $p->foto) }}" width="60" alt="Foto do medico">
                        @else
                            Sem foto
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('medicos.edit', $p) }}">Editar</a> |
                        <form action="{{ route('medicos.destroy', $p) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Tem certeza que deseja excluir?')">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>