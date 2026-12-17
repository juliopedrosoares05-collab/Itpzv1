<x-layouts.guest title="Confirmação">
    <div>
        <h2 class="text-xl font-semibold text-texto">Confirmar código</h2>
        <p class="mt-2 text-sm leading-6 text-texto-suave">
            Enviámos um código de confirmação para o seu {{ $canal }} registado. Introduza o código para continuar.
            @if($destino)
                <span class="block mt-1">Destino: {{ $destino }}</span>
            @endif
        </p>

        @if (session('status'))
            <x-ui.alerta tipo="sucesso" class="mt-4">{{ session('status') }}</x-ui.alerta>
        @endif

        @if ($errors->any())
            <x-ui.alerta tipo="erro" class="mt-4">{{ $errors->first() }}</x-ui.alerta>
        @endif

        <form method="POST" action="{{ route('two-factor.store') }}" class="mt-6 space-y-4">
            @csrf
            <x-ui.campo label="Código de confirmação" for="codigo">
                <input id="codigo" name="codigo" type="text" inputmode="numeric" autocomplete="one-time-code" required autofocus
                    class="itpz-input" placeholder="000000">
            </x-ui.campo>

            <x-ui.botao variante="principal" tipo="submit" class="w-full">Confirmar</x-ui.botao>
        </form>

        <form method="POST" action="{{ route('two-factor.resend') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-sm font-medium text-marca-hover hover:underline">Reenviar código</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 border-t border-borda pt-4">
            @csrf
            <button type="submit" class="text-sm font-medium text-texto-suave hover:text-texto">Cancelar e voltar</button>
        </form>
    </div>
</x-layouts.guest>