<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Medicos - SP MEDICAL GROUP</title>
</head>
<body>
    <!--
        FORMULÁRIO REUTILIZÁVEL PARA CREATE/EDIT
        Parâmetros esperados:
        - $action: URL para submissão
        - $method: Método HTTP (POST/PUT)
        - $buttonText: Texto do botão de submit
        - $medico (opcional): Model Medico para edição
    -->
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($method === 'PUT')
            @method('PUT')
        @endif

        <!-- Campo Nome -->
        <div>
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" 
                   value="{{ old('nome', $medico->nome ?? '') }}" required>
        </div>

        <!-- Campo CRM -->
        <div>
            <label for=crm>CRM:</label>
            <input type="text" id="crm" name="crm" 
                   value="{{ old('crm', $medico->crm ?? '') }}" required>
        </div>

        <!-- Campo Email -->
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" 
                   value="{{ old('email', $medico->email ?? '') }}" required>
        </div>


        <!-- Campo Foto -->
        <div>
            <label for="foto">Foto:</label>
            <input type="file" id="foto" name="foto">
            
            @if(isset($medico) && $medico->foto)
                <div>
                    <img src="{{ asset('storage/' . $medico->foto) }}" 
                         width="100" alt="Foto atual do medica">
                </div>
            @endif
        </div>

        <!-- Botão de Submissão -->
        <button type="submit">{{ $buttonText }}</button>
    </form>
</body>
</html>