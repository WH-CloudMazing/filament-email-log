<?php

use Cloudmazing\FilamentEmailLog\Filament\Resources\EmailResource;
use Cloudmazing\FilamentEmailLog\Models\Email;
use function Pest\Laravel\actingAs;

/**
 * Returns the attributes of the iframe that previews the HTML mail body.
 *
 * @return array<string, string>
 */
function htmlPreviewIframeAttributes(string $pageHtml): array
{
    $document = new DOMDocument();
    @$document->loadHTML($pageHtml);

    $iframes = $document->getElementsByTagName('iframe');
    expect($iframes->length)->toBe(1);

    $attributes = [];
    foreach ($iframes->item(0)->attributes as $attribute) {
        $attributes[$attribute->name] = $attribute->value;
    }

    return $attributes;
}

it('sandboxes the HTML preview so a script in the mail body cannot run', function () {
    $payload = '<p>Hello</p><script>window.parent.document.title = "xss"</script>';

    $email = Email::factory()->create(['html_body' => $payload]);

    $response = actingAs($this->adminUser)
        ->get(EmailResource::getUrl('view', ['record' => $email->id]))
        ->assertSuccessful();

    $attributes = htmlPreviewIframeAttributes($response->getContent());

    // The mail body is shown in the frame, and only there.
    expect($attributes['srcdoc'])->toContain($payload);

    expect($attributes)->toHaveKey('sandbox');

    $tokens = preg_split('/\s+/', strtolower($attributes['sandbox']), -1, PREG_SPLIT_NO_EMPTY);

    expect($tokens)
        ->not->toContain('allow-scripts')
        ->not->toContain('allow-same-origin');
});

it('does not let the mail body break out of the srcdoc attribute', function () {
    $payload = '"></iframe><script>window.xss = true</script><iframe srcdoc="';

    $email = Email::factory()->create(['html_body' => $payload]);

    $response = actingAs($this->adminUser)
        ->get(EmailResource::getUrl('view', ['record' => $email->id]))
        ->assertSuccessful();

    $attributes = htmlPreviewIframeAttributes($response->getContent());

    expect($attributes['srcdoc'])->toContain($payload);
    expect($response->getContent())->not->toContain('<script>window.xss = true</script>');
});
