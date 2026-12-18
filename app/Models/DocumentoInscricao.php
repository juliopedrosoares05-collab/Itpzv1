<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DocumentoInscricao extends Model
{
    use HasFactory;

    public const ESTADO_PENDENTE = 'pendente';
    public const ESTADO_APROVADO = 'aprovado';
    public const ESTADO_REJEITADO = 'rejeitado';

    /**
     * @return array<string, string>
     */
    public static function tiposObrigatorios(): array
    {
        return [
            'bilhete_identidade' => 'Bilhete de Identidade / Documento de identificação',
            'certificado_habilitacoes' => 'Certificado de habilitações literárias',
            'certificado_conclusao' => 'Certificado de conclusão do nível anterior',
            'fotografia' => 'Fotografia tipo passe',
            'atestado_medico' => 'Atestado médico',
        ];
    }

    protected $table = 'documentos_inscricao';

    protected $fillable = [
        'pre_registo_estudante_id',
        'tipo',
        'nome_original',
        'caminho',
        'mime_type',
        'tamanho_bytes',
        'estado',
        'observacao',
        'validado_por',
        'validado_em',
    ];

    protected function casts(): array
    {
        return [
            'validado_em' => 'datetime',
            'tamanho_bytes' => 'integer',
        ];
    }

    public function preRegisto(): BelongsTo
    {
        return $this->belongsTo(PreRegistoEstudante::class, 'pre_registo_estudante_id');
    }

    public function validador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validado_por');
    }

    public function nomeTipo(): string
    {
        return static::tiposObrigatorios()[$this->tipo] ?? $this->tipo;
    }

    public function existeFicheiro(): bool
    {
        return $this->caminho && Storage::disk('local')->exists($this->caminho);
    }
}
