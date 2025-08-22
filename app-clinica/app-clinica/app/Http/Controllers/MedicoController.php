<?php

namespace App\Http\Controllers;

use App\Models\Medicos;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\MedicosExport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;
use App\Models\Medico;

class MedicoController extends Controller
{
    // =============================================
    // MÉTODOS DE VISUALIZAÇÃO
    // =============================================
    
    /**
     * Exibe a lista de medicoss
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $medicos = Medico::all();
        return view('medicos.index', compact('medicos'));
    }

    /**
     * Mostra o formulário de criação de medicos
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('medicos.create');
    }

    /**
     * Mostra o formulário de edição de medico
     * @param Medico $medico
     * @return \Illuminate\View\View
     */
    public function edit(Medico $medico)
    {
        return view('medicos.edit', compact('medico'));
    }

    // =============================================
    // MÉTODOS DE CRUD (CREATE, READ, UPDATE, DELETE)
    // =============================================

    /**
     * Armazena um novo medico no banco de dados
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'crm' => 'required|string|max:14',
            'email' => 'required|email|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('fotos', 'public');
            $validated['foto'] = $fotoPath;
        }

        Medico::create($validated);

        return redirect()->route('medicos.index')
            ->with('success', 'Medico cadastrado com sucesso!');
    }

    /**
     * Atualiza um medico existente
     * @param Request $request
     * @param Medico $medico
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Medico $medico)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'crm' => 'required|string|max:14|unique:medicos,crm,' . $medico->id,
            'email' => 'required|email|max:100|unique:medicos,email,' . $medico->id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($medico->foto) {
                Storage::disk('public')->delete($medico->foto);
            }
            $medico->foto = $request->file('foto')->store('medicos', 'public');
        }

        $medico->update([
            'nome' => $request->nome,
            'email' => $request->email,
            'foto' => $request->foto,
            'crm' => $request->crm,
        ]);

        return redirect()->route('medicos.index')
            ->with('success', 'Medico atualizado!');
    }

    /**
     * Remove um medico do banco de dados
     * @param Medico $medico
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Medico $medico)
    {
        if ($medico->foto) {
            Storage::disk('public')->delete($medico->foto);
        }
        $medico->delete();
        return redirect()->route('medicos.index')
            ->with('success', 'Medico excluído!');
    }

    // =============================================
    // MÉTODOS DE EXPORTAÇÃO DE DADOS
    // =============================================

    /**
     * Exporta Medicos para PDF
     * @return \Illuminate\Http\Response
     */
    public function exportPdf()
    {
         $medicos = Medico::all();
        $pdf = Pdf::loadView('medicos.pdf', compact('medicos'));
        return $pdf->download('medicos.pdf');
    }

    /**
     * Exporta medicos para CSV (manual)
     * @return \Illuminate\Http\Response
     */
    public function exportCsv()
    {$medicos = Medico::all(['nome', 'crm', 'email','foto']); //dados para serem importados

        $nomeArquivo = 'medicos.csv'; //criando o arquivo

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$nomeArquivo\"", //para baixar o arquivo .CSV
        ];

        $callback = function () use ($medicos) {
            $file = fopen('php://output', 'w'); //função que será chamada quando for a hora de montar o arquivo com os dados no navegador (abre o arquivo)

            fputcsv($file, ['Nome', 'CRM', 'Email', 'Foto']); //escreve o cabeçalho do CSV

            foreach ($medicos as $medico) {
                fputcsv($file, [
                    $medico->nome,
                    $medico->crm,
                    $medico->email,
                    $medico->foto,
                ]);
            } //escreve os dados de cada paciente

            fclose($file); //fecha o arquivo
        };

        return response()->stream($callback, 200, $headers); //entrega o arquivo .CSV baixado no navegador escolhido
    }

}
    