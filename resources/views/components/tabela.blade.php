<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }} style="border:1px solid var(--borda);border-radius:10px;background:var(--superficie);">
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        {{ $slot }}
    </table>
</div>