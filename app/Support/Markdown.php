<?php

namespace App\Support;

use League\CommonMark\GithubFlavoredMarkdownConverter;
use Illuminate\Support\HtmlString;

class Markdown
{
    public static function parse(string $text): HtmlString
    {
        $converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return new HtmlString($converter->convert($text)->getContent());
    }
}
