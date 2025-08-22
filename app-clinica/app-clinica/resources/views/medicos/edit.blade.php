<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Medico - SP MEDICAL GROUP</title>
</head>
<body>
    <h1>Editar Medico</h1>
    
    <!-- Inclui o formulário reutilizável com dados do medico -->
    @include('medicos._form', [
        'action' => route('medicos.update', $medico),
        'method' => 'PUT',
        'medico' => $medico,
        'buttonText' => 'Atualizar',
    ])
    
    <!-- Link para voltar à lista -->
    <div>
        <a href="{{ route('medicos.index') }}">← Voltar para a lista</a>
    </div>
</body>
</html>