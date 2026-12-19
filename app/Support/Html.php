<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Throwable;

class Html
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'b', 'strong', 'i', 'em', 'u', 'del', 'ul', 'ol', 'li',
        'h1', 'h2', 'h3', 'h4', 'a', 'table', 'thead', 'tbody', 'tr', 'th',
        'td', 'div', 'span', 'blockquote', 'img', 'figure', 'figcaption',
    ];

    private const REMOVE_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template'];

    public static function clean(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        if (! class_exists(DOMDocument::class)) {
            return htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            $document->loadHTML(
                '<!doctype html><html><head><meta charset="utf-8"></head><body><div id="sanitizer-root">'.$html.'</div></body></html>',
                LIBXML_NONET | LIBXML_HTML_NODEFDTD,
            );
            $root = $document->getElementById('sanitizer-root');

            if (! $root instanceof DOMElement) {
                return htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }

            self::sanitizeChildren($root);

            $clean = '';
            foreach ($root->childNodes as $child) {
                $clean .= $document->saveHTML($child);
            }

            return $clean;
        } catch (Throwable) {
            return htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                if ($child->nodeType !== XML_TEXT_NODE) {
                    $parent->removeChild($child);
                }

                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, self::REMOVE_WITH_CONTENT, true)) {
                $parent->removeChild($child);

                continue;
            }

            self::sanitizeChildren($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);

                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                $name = strtolower($attribute->name);
                $allowed = in_array($name, ['class', 'title'], true)
                    || ($tag === 'a' && in_array($name, ['href', 'target'], true))
                    || ($tag === 'img' && in_array($name, ['src', 'alt', 'width', 'height'], true))
                    || (in_array($tag, ['td', 'th'], true) && in_array($name, ['colspan', 'rowspan'], true));

                if (! $allowed
                    || ($tag === 'a' && $name === 'target' && $attribute->value !== '_blank')
                    || self::isUnsafeAttribute($tag, $name, $attribute->value)) {
                    $child->removeAttributeNode($attribute);
                }
            }

            if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    private static function isUnsafeAttribute(string $tag, string $name, string $value): bool
    {
        if (preg_match('/[\x00-\x20]*on[a-z]+\s*=/i', $name)) {
            return true;
        }

        if ($name === 'href') {
            if (preg_match('/[\x00-\x20]/', $value) || str_starts_with($value, '//') || str_contains($value, '\\')) {
                return true;
            }

            $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

            return $scheme !== '' && ! in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
        }

        if ($name === 'src' && $tag === 'img') {
            return $value === ''
                || str_starts_with($value, '//')
                || str_contains($value, '\\')
                || parse_url($value, PHP_URL_SCHEME) !== null
                || parse_url($value, PHP_URL_HOST) !== null;
        }

        return false;
    }
}
