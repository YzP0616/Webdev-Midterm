<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'div',
        'p',
        'br',
        'strong',
        'b',
        'em',
        'i',
        'del',
        's',
        'h1',
        'h2',
        'h3',
        'blockquote',
        'ul',
        'ol',
        'li',
        'pre',
        'code',
        'a',
    ];

    private const DROP_CONTENT_TAGS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'svg',
    ];

    /**
     * Sanitize rich-text HTML by keeping only safe formatting tags and safe links.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->loadHTML(
            '<?xml encoding="utf-8" ?><div id="sanitizer-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $doc->getElementById('sanitizer-root');
        if (! $root) {
            return e($html);
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType !== XML_ELEMENT_NODE || ! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_CONTENT_TAGS, true)) {
                $node->removeChild($child);
                continue;
            }

            self::sanitizeNode($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            self::sanitizeAttributes($child, $tag);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $href = null;

        if ($tag === 'a' && $element->hasAttribute('href')) {
            $candidate = trim($element->getAttribute('href'));
            if (preg_match('/^(https?:\/\/|mailto:|\/)/i', $candidate)) {
                $href = $candidate;
            }
        }

        while ($element->attributes->length > 0) {
            $element->removeAttributeNode($element->attributes->item(0));
        }

        if ($tag === 'a' && $href !== null) {
            $element->setAttribute('href', $href);
            $element->setAttribute('rel', 'noopener noreferrer');
            $element->setAttribute('target', '_blank');
        }
    }
}
