<x-filament-forms::field-wrapper
    :id="$getId()"
    :label="$getLabel()"
    :label-sr-only="$isLabelHidden()"
    :helper-text="$getHelperText()"
    :hint="$getHint()"
    :hint-icon="$getHintIcon()"
    :required="$isRequired()"
    :state-path="$getStatePath()">
    <div>
        {{-- The mail body is untrusted: an empty sandbox blocks scripts and gives the frame an opaque origin. --}}
        <iframe class="w-full h-screen" sandbox="" srcdoc=" {{ $getState() }}" seamless frameborder="0"></iframe>
    </div>
</x-filament-forms::field-wrapper>
