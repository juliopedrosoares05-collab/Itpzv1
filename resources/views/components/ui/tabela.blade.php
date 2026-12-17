<div {{ $attributes->merge(['class' => 'table-wrap']) }}>
    <table class="table">
        {{ $slot }}
    </table>
</div>