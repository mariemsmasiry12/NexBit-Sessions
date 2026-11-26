@php $current = app()->getLocale(); @endphp
<div style="display:flex; gap:.5rem; align-items:center; margin-inline-end:.75rem;">
    <x-filament::button tag="a" :href="route('admin.locale', 'ar')" size="sm"
        :color="$current === 'ar' ? 'primary' : 'gray'" :outlined="$current !== 'ar'">
        العربية
    </x-filament::button>
    <x-filament::button tag="a" :href="route('admin.locale', 'en')" size="sm"
        :color="$current === 'en' ? 'primary' : 'gray'" :outlined="$current !== 'en'">
        English
    </x-filament::button>
</div>