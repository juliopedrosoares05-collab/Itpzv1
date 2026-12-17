<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Código de confirmação de acesso</title>
</head>
<body style="margin:0; padding:0; background:rgb(246,250,248); font-family:Arial, Helvetica, sans-serif; color:rgb(15,31,26);">
    <div style="max-width:640px; margin:0 auto; padding:24px;">
        <div style="background:rgb(255,255,255); border:1px solid rgb(207,224,216); border-radius:10px; padding:24px;">
            <h1 style="margin:0 0 8px; font-size:20px; color:rgb(17,59,42);">{{ config('instituto.sigla', 'ITPZ') }} - {{ config('instituto.nome') }}</h1>
            <p style="margin:0 0 20px; font-size:14px; color:rgb(62,92,82);">{{ config('instituto.localidade', 'Mocuba') }}</p>

            <h2 style="margin:0 0 12px; font-size:18px; color:rgb(15,31,26);">
                {{ $reenviando ? 'Novo código de confirmação' : 'Código de confirmação de acesso' }}
            </h2>

            <p style="margin:0 0 14px; font-size:15px; line-height:1.6;">
                Recebeu este email porque foi solicitado um acesso à sua conta no sistema de gestão do {{ config('instituto.sigla', 'ITPZ') }}.
            </p>

            <div style="margin:20px 0; padding:16px; background:rgb(246,250,248); border:1px solid rgb(207,224,216); border-radius:8px; text-align:center;">
                <span style="display:block; font-size:12px; color:rgb(62,92,82); margin-bottom:6px;">Código de confirmação</span>
                <strong style="font-size:28px; letter-spacing:6px; color:rgb(17,59,42);">{{ $codigo }}</strong>
            </div>

            <p style="margin:0 0 8px; font-size:14px; line-height:1.6; color:rgb(62,92,82);">
                Este código é válido por {{ $minutosValidade }} minutos e só pode ser utilizado uma vez.
            </p>
            <p style="margin:0; font-size:14px; line-height:1.6; color:rgb(62,92,82);">
                Se não solicitou este acesso, ignore este email.
            </p>
        </div>
    </div>
</body>
</html>
