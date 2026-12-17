<x-layouts.guest title="Recuperar senha">
    <div>
        <h2 class="text-xl font-semibold text-texto">Esqueci a senha</h2>
        <p class="mt-2 text-sm leading-6 text-texto-suave">
            Por motivos de segurança, a reposição de senha é feita pela Secretaria Académica.
        </p>
        <p class="mt-3 text-sm leading-6 text-texto-suave">
            Dirija-se à Secretaria do instituto com o seu documento de identificação (ou número de estudante) para solicitar a reposição da senha.
        </p>

        <div class="mt-6">
            <x-ui.botao variante="secundario" :href="route('login')">Voltar ao login</x-ui.botao>
        </div>
    </div>
</x-layouts.guest>