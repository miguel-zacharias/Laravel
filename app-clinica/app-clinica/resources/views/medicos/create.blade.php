<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Medico - SP MEDICAL GROUP</title>
</head>
<body>
    <h1>Cadastrar Novo Medico</h1>
    
    <!-- Inclui o formulário reutilizável -->
    @include('medicos._form', [
        'action' => route('medicos.store'),
        'method' => 'POST',
        'buttonText' => 'Cadastrar',
    ])
    
    <!-- Link para voltar à lista -->
    <div>
        <a href="{{ route('medicos.index') }}">← Voltar para a lista</a>
    </div>
</body>
</html>