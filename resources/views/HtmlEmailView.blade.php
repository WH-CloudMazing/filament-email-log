<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div>
        <iframe class="w-full h-screen" srcdoc=" {{ $getState() }}" seamless frameborder="0"></iframe>
    </div>
</x-dynamic-component>
