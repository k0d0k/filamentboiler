@php
    use Modules\Appearance\Support\Appearance;
@endphp

{{-- Runtime skin: repaints every --primary-* variable without a rebuild. --}}
{!! Appearance::skinCss() !!}

<script>
    document.documentElement.setAttribute('lang', @js(app()->getLocale()));
    document.documentElement.setAttribute('dir', @js(Appearance::dir()));
</script>
