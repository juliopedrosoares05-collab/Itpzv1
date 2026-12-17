<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $reenviando ? 'Dados de acesso do estudante' : 'Confirmação de inscrição' }}</title>
</head>
<body style="margin:0; padding:0; background:rgb(246,250,248); font-family:Arial, Helvetica, sans-serif; color:rgb(15,31,26);">
    <div style="max-width:640px; margin:0 auto; padding:24px;">
        <div style="background:rgb(255,255,255); border:1px solid rgb(207,224,216); border-radius:10px; padding:24px;">
            <h1 style="margin:0 0 8px; font-size:20px; color:rgb(17,59,42);">{{ config('instituto.sigla', 'ITPZ') }} - {{ config('instituto.nome') }}</h1>
            <p style="margin:0 0 20px; font-size:14px; color:rgb(62,92,82);">{{ config('instituto.localidade', 'Mocuba') }}</p>

            <h2 style="margin:0 0 12px; font-size:18px; color:rgb(15,31,26);">
                {{ $reenviando ? 'Dados de acesso do estudante' : 'Inscrição confirmada' }}
            </h2>

            <p style="margin:0 0 14px; font-size:15px; line-height:1.6;">
                Olá, <strong>{{ $preRegisto->nome_completo }}</strong>.
            </p>

            @if($reenviando)
                <p style="margin:0 0 14px; font-size:15px; line-height:1.6;">
                    Seguem os dados de acesso da sua conta de estudante no {{ config('instituto.sigla', 'ITPZ') }}.
                </p>
            @else
                <p style="margin:0 0 14px; font-size:15px; line-height:1.6;">
                    O seu pré-registo foi confirmado pela Secretaria do {{ config('instituto.sigla', 'ITPZ') }}. A sua conta de estudante foi criada.
                </p>
            @endif

            <table style="width:100%; border-collapse:collapse; margin:16px 0; font-size:14px;">
                <tr>
                    <td style="padding:8px 10px; border:1px solid rgb(207,224,216); background:rgb(246,250,248); font-weight:bold; width:40%;">Nome</td>
                    <td style="padding:8px 10px; border:1px solid rgb(207,224,216);">{{ $preRegisto->nome_completo }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid rgb(207,224,216); background:rgb(246,250,248); font-weight:bold;">Curso</td>
                    <td style="padding:8px 10px; border:1px solid rgb(207,224,216);">{{ $preRegisto->curso?->nome ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px; border:1px solid rgb(207,224,216); background:rgb(246,250,248); font-weight:bold;">Nº de estudante / Utilizador</td>
                    <td style="padding:8px 10px; border:1px solid rgb(207,224,216);"><strong>{{ $estudante?->numero_estudante ?? $preRegisto->estudante?->numero_estudante ?? '-' }}</strong></td>
                </tr>
                @if(!empty($senhaTemporaria))
                    <tr>
                        <td style="padding:8px 10px; border:1px solid rgb(207,224,216); background:rgb(246,250,248); font-weight:bold;">Senha temporária</td>
                        <td style="padding:8px 10px; border:1px solid rgb(207,224,216);"><strong>{{ $senhaTemporaria }}</strong></td>
                    </tr>
                @endif
            </table>

            @if(!empty($senhaTemporaria))
                <p style="margin:0 0 14px; font-size:14px; line-height:1.6;">
                    Para entrar no sistema, aceda à página de login, use o seu <strong>número de estudante</strong> como utilizador e a <strong>senha temporária</strong> acima. No primeiro acesso, será pedido que altere a senha.
                </p>
            @else
                <p style="margin:0 0 14px; font-size:14px; line-height:1.6;">
                    Para entrar no sistema, use o seu <strong>número de estudante</strong> como utilizador. Se não souber a sua senha, dirija-se à Secretaria do {{ config('instituto.sigla', 'ITPZ') }} para reposição.
                </p>
            @endif

            <p style="margin:0; font-size:13px; line-height:1.6; color:rgb(62,92,82);">
                Se não fez este pedido, ignore esta mensagem ou contacte a Secretaria do {{ config('instituto.sigla', 'ITPZ') }}.
            </p>
        </div>
    </div>
</body>
</html>
