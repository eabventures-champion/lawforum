<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Allow-list based HTML sanitizer for user-authored blog content (Quill editor output).
 * Strips scripts, event handlers, dangerous URLs and any tag/attribute not explicitly allowed.
 */
class BlogHtmlSanitizer
{
    /** Tags whose content is kept. */
    protected static $allowedTags = [
        'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'sub', 'sup', 'span', 'mark',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code',
        'ul', 'ol', 'li', 'a', 'img', 'figure', 'figcaption', 'iframe',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    /** Tags removed together with their content. */
    protected static $dropTags = [
        'script', 'style', 'object', 'embed', 'applet', 'form', 'input', 'button', 'textarea', 'select',
        'option', 'meta', 'link', 'base', 'svg', 'math', 'frame', 'frameset', 'noscript', 'template', 'title', 'head',
    ];

    protected static $allowedAttributes = [
        'href', 'src', 'alt', 'title', 'class', 'target', 'rel', 'style', 'width', 'height',
        'colspan', 'rowspan', 'frameborder', 'allowfullscreen', 'spellcheck', 'data-list',
    ];

    protected static $iframeHosts = '#^https://(www\.)?(youtube\.com/embed/|youtube-nocookie\.com/embed/|player\.vimeo\.com/video/)#i';

    public static function clean(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="__blog_root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = (new DOMXPath($doc))->query('//div[@id="__blog_root"]')->item(0);
        if (!$root) {
            return e(strip_tags($html));
        }

        static::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }
        return trim($out);
    }

    protected static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, static::$dropTags, true)) {
                $node->removeChild($child);
                continue;
            }

            if (!in_array($tag, static::$allowedTags, true)) {
                // Unwrap: keep (sanitized) children, drop the element itself
                static::walk($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            if (!static::cleanAttributes($child, $tag)) {
                $node->removeChild($child);
                continue;
            }

            static::walk($child);
        }
    }

    /**
     * @return bool false if the element must be removed entirely
     */
    protected static function cleanAttributes(DOMElement $el, string $tag): bool
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            $value = trim($attr->nodeValue);

            if (!in_array($name, static::$allowedAttributes, true)) {
                $el->removeAttribute($attr->nodeName);
                continue;
            }

            if ($name === 'href' && !static::isSafeUrl($value, false)) {
                $el->removeAttribute($attr->nodeName);
            } elseif ($name === 'src') {
                if ($tag === 'iframe') {
                    if (!preg_match(static::$iframeHosts, $value)) {
                        return false;
                    }
                } elseif (!static::isSafeUrl($value, $tag === 'img')) {
                    return false;
                }
            } elseif ($name === 'style' && preg_match('/expression|javascript|vbscript|url\s*\(|behavior|@import|position\s*:\s*fixed/i', $value)) {
                $el->removeAttribute($attr->nodeName);
            } elseif ($name === 'target' && $value !== '_blank') {
                $el->removeAttribute($attr->nodeName);
            }
        }

        if ($tag === 'iframe' && !$el->hasAttribute('src')) {
            return false;
        }
        if ($tag === 'img' && !$el->hasAttribute('src')) {
            return false;
        }
        if ($tag === 'a' && $el->hasAttribute('href')) {
            $el->setAttribute('rel', 'noopener noreferrer nofollow');
            if (preg_match('#^https?://#i', $el->getAttribute('href'))) {
                $el->setAttribute('target', '_blank');
            }
        }

        return true;
    }

    protected static function isSafeUrl(string $url, bool $allowDataImage): bool
    {
        // Normalise to defeat obfuscation like "java\nscript:" or encoded entities
        $normalized = strtolower(preg_replace('/[\x00-\x20]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        if ($normalized === '' || $normalized[0] === '/' || $normalized[0] === '#' || $normalized[0] === '?') {
            return true;
        }
        if ($allowDataImage && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#', $normalized)) {
            return true;
        }
        if (preg_match('#^(https?:|mailto:|tel:)#', $normalized)) {
            return true;
        }
        // Relative path without a scheme (e.g. "uploads/blog/x.png")
        return !preg_match('#^[a-z][a-z0-9+.\-]*:#', $normalized);
    }
}
