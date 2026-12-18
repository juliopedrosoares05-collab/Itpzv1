<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreRegistoEstudante extends Model
{
    use HasFactory;

    public const ESTADO_INSCRITO_POR_CADASTRAR = 'inscrito_por_cadastrar';
    public const ESTADO_CONFIRMADO = 'confirmado';

    protected $table = 'pre_registos_estudantes';

    protected $fillable = [
        'codigo_protocolo',
        'utilizador_consulta',
        'nome_completo',
        'data_nascimento',
        'sexo',
        'tipo_documento',
        'numero_documento',
        'telefone',
        'email',
        'morada',
        'curso_id',
        'regime',
        'centro',
        'senha_consulta_hash',
        'estado',
        'estudante_id',
        'confirmado_por',
        'confirmado_em',
        'email_confirmacao_enviado_em',
    ];

    protected $hidden = [
        'senha_consulta_hash',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'confirmado_em' => 'datetime',
            'email_confirmacao_enviado_em' => 'datetime',
        ];
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function confirmadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmado_por');
    }

    public function estudante(): BelongsTo
    {
        return $this->belongsTo(Estudante::class, 'estudante_id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(DocumentoInscricao::class, 'pre_registo_estudante_id');
    }

    public function podeConsultar(): bool
    {
        return $this->estado === self::ESTADO_INSCRITO_POR_CADASTRAR;
    }

    public function estaConfirmado(): bool
    {
        return $this->estado === self::ESTADO_CONFIRMADO;
    }

    /**
     * @return array<int, array{tipo:string,label:string,documento:DocumentoInscricao|null}>
     */
    public function checklistDocumentos(): array
    {
        $documentos = $this->relationLoaded('documentos')
            ? $this->documentos->keyBy('tipo')
            : $this->documentos()->get()->keyBy('tipo');

        $lista = [];
        foreach (DocumentoInscricao::tiposObrigatorios() as $tipo => $label) {
            $lista[] = [
                'tipo' => $tipo,
                'label' => $label,
                'documento' => $documentos->get($tipo),
            ];
        }

        return $lista;
    }

    public function documentosTodosAprovados(): bool
    {
        $documentos = $this->relationLoaded('documentos')
            ? $this->documentos
            : $this->documentos()->get();

        $porTipo = $documentos->keyBy('tipo');
        foreach (array_keys(DocumentoInscricao::tiposObrigatorios()) as $tipo) {
            $doc = $porTipo->get($tipo);
            if (! $doc || $doc->estado !== DocumentoInscricao::ESTADO_APROVADO) {
                return false;
            }
        }

        return true;
    }
}
