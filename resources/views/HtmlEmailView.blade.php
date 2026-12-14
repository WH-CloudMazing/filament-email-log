<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div>
        {{-- The mail body is untrusted: an empty sandbox blocks scripts and gives the frame an opaque origin. --}}
        <iframe class="w-full h-screen" sandbox="" srcdoc=" {{ $getState() }}" seamless frameborder="0"></iframe>
    </div>
</x-dynamic-component>
