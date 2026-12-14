<?php

use Filament\Forms\ComponentContainer;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\ViewErrorBag;
use Livewire\Component;

/**
 * Renders the HTML preview field on its own and returns the attributes of its iframe.
 *
 * @return array<string, string>
 */
function htmlPreviewIframeAttributes(string $mailBody): array
{
    $livewire = new class extends Component implements HasForms
    {
        use InteractsWithForms;

        public array $data = [];
    };
    $livewire->data = ['html_body' => $mailBody];

    $field = ViewField::make('html_body')
        ->view('filament-email-log::HtmlEmailView')
        ->container(ComponentContainer::make($livewire)->statePath('data'));

    // Outside a web request no middleware shares the validation errors the field wrapper reads.
    view()->share('errors', new ViewErrorBag());

    $document = new DOMDocument();
    @$document->loadHTML($field->toHtml());

    $iframes = $document->getElementsByTagName('iframe');
    expect($iframes->length)->toBe(1);

    $attributes = [];
    foreach ($iframes->item(0)->attributes as $attribute) {
        $attributes[$attribute->name] = $attribute->value;
    }

    return $attributes;
}

it('sandboxes the HTML preview so a script in the mail body cannot run', function () {
    $mailBody = '<p>Hello</p><script>window.parent.document.title = "xss"</script>';

    $attributes = htmlPreviewIframeAttributes($mailBody);

    // The mail body is shown in the frame, and only there.
    expect($attributes['srcdoc'])->toContain($mailBody);

    expect($attributes)->toHaveKey('sandbox');

    $tokens = preg_split('/\s+/', strtolower($attributes['sandbox']), -1, PREG_SPLIT_NO_EMPTY);

    expect($tokens)
        ->not->toContain('allow-scripts')
        ->not->toContain('allow-same-origin');
});
