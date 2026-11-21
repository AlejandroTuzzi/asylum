<x-filament-widgets::widget>
    <div @class(['am-dash', 'am-dash--single' => empty($checklist)])>
        <x-filament::section class="am-dash__actions">
            <x-slot name="heading">Accesos rápidos</x-slot>
            <div class="am-quick">
                @foreach ($actions as $a)
                    <a href="{{ $a['url'] }}" class="am-quick__item" @if ($a['external'] ?? false) target="_blank" rel="noopener" @endif>
                        <x-filament::icon :icon="$a['icon']" class="am-quick__icon" />
                        <span>{{ $a['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </x-filament::section>

        @if (! empty($checklist))
        @php($done = collect($checklist)->where('ok', true)->count())
        <x-filament::section collapsible :collapsed="$done === count($checklist)" class="am-dash__checklist">
            <x-slot name="heading">Pendientes para lanzar ({{ $done }}/{{ count($checklist) }})</x-slot>
            <x-slot name="description">Lo que el brief marca como (CONFIRMAR) o (LUCAS) antes de publicar.</x-slot>
            <div class="am-progress"><span style="width: {{ round($done / max(1, count($checklist)) * 100) }}%"></span></div>
            <ul class="am-check">
                @foreach ($checklist as $item)
                    <li @class(['is-done' => $item['ok']])>
                        <x-filament::icon :icon="$item['ok'] ? 'heroicon-s-check-circle' : 'heroicon-o-ellipsis-horizontal-circle'" class="am-check__icon" />
                        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </x-filament::section>
        @endif
    </div>
</x-filament-widgets::widget>
