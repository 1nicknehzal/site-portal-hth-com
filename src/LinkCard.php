<?php

class LinkCard
{
    private string $url;
    private string $title;

    public function __construct(string $url, string $title)
    {
        $this->url = $url;
        $this->title = $title;
    }

    public function render(): string
    {
        $safeUrl = htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
        $safeTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<div class="link-card">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer">
        <span class="link-card-title">{$safeTitle}</span>
        <span class="link-card-url">{$safeUrl}</span>
    </a>
</div>
HTML;
    }

    public static function fromConfig(array $config): self
    {
        return new self(
            $config['url'] ?? '#',
            $config['title'] ?? 'Untitled'
        );
    }
}

function renderLinkCard(string $url, string $title): string
{
    $card = new LinkCard($url, $title);
    return $card->render();
}

function renderLinkCardsFromArray(array $items): string
{
    $output = '';
    foreach ($items as $item) {
        $url = $item['url'] ?? '#';
        $title = $item['title'] ?? '';
        $output .= renderLinkCard($url, $title);
    }
    return $output;
}

$demoData = [
    [
        'url' => 'https://site-portal-hth.com',
        'title' => '华体会体育'
    ],
    [
        'url' => 'https://example.com',
        'title' => 'Example Site'
    ]
];

$rendered = renderLinkCardsFromArray($demoData);
echo $rendered;