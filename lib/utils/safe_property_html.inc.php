<?php
/**
 * Безопасная подстановка значений свойств в HTML.
 *
 * Значения свойств могут приходить из внешних интеграций, поэтому простой
 * отказ от htmlspecialchars открывает stored XSS. Функция сохраняет
 * допустимую разметку (жирный текст, ссылки, изображения, таблицы), но
 * вырезает исполняемые теги, обработчики событий и опасные схемы URL.
 *
 * PHP 7.3+, без внешних зависимостей.
 */

if (!function_exists('mj_safe_property_html')) {
    function mj_safe_property_html($value)
    {
        $value = (string)$value;
        if ($value === '') {
            return '';
        }

        static $cache = array();
        $key = md5($value);
        if (isset($cache[$key])) {
            return $cache[$key];
        }

        // Быстрый путь: чистый текст экранируется без парсера.
        if (strpos($value, '<') === false) {
            $out = htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $cache[$key] = $out;
            return $out;
        }

        if (!class_exists('DOMDocument')) {
            $out = htmlspecialchars(strip_tags($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $cache[$key] = $out;
            return $out;
        }

        $allowedTags = array(
            'a', 'b', 'strong', 'i', 'em', 'u', 's', 'small', 'br', 'p', 'span', 'div',
            'ul', 'ol', 'li', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th',
            'blockquote', 'pre', 'code', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'img'
        );
        $allowedAttrs = array('href', 'src', 'alt', 'title', 'class', 'width', 'height', 'colspan', 'rowspan');
        $dropTags = array('script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea');

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $doc->loadHTML('<?xml encoding="UTF-8"?><div id="mj-safe-root">' . $value . '</div>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            $out = htmlspecialchars(strip_tags($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $cache[$key] = $out;
            return $out;
        }

        $root = null;
        foreach ($doc->getElementsByTagName('div') as $node) {
            if ($node->getAttribute('id') === 'mj-safe-root') {
                $root = $node;
                break;
            }
        }
        if (!$root) {
            $out = htmlspecialchars(strip_tags($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $cache[$key] = $out;
            return $out;
        }

        $clean = function ($node) use (&$clean, $allowedTags, $allowedAttrs, $dropTags, $doc) {
            for ($child = $node->firstChild; $child !== null;) {
                $next = $child->nextSibling;
                if ($child instanceof DOMElement) {
                    $tag = strtolower($child->tagName);
                    if (in_array($tag, $dropTags, true)) {
                        $node->removeChild($child);
                        $child = $next;
                        continue;
                    }
                    if (!in_array($tag, $allowedTags, true)) {
                        // Неизвестный тег заменяется его текстом.
                        $text = $doc->createTextNode($child->textContent);
                        $node->replaceChild($text, $child);
                        $child = $next;
                        continue;
                    }
                    $attrs = array();
                    foreach ($child->attributes as $attr) {
                        $attrs[] = $attr;
                    }
                    foreach ($attrs as $attr) {
                        $name = strtolower($attr->name);
                        $val = trim($attr->value);
                        if (!in_array($name, $allowedAttrs, true)) {
                            $child->removeAttributeNode($attr);
                            continue;
                        }
                        if (($name === 'href' || $name === 'src')) {
                            if ($val === '' || preg_match('#^(?:javascript|data|vbscript|file):#i', $val)) {
                                $child->removeAttributeNode($attr);
                                continue;
                            }
                            // Относительные ссылки и корневые пути разрешены.
                            if (!preg_match('#^(?:https?://|mailto:|/|\./|\#)#i', $val)) {
                                $child->removeAttributeNode($attr);
                                continue;
                            }
                        }
                    }
                    if (strtolower($child->tagName) === 'a') {
                        $child->setAttribute('rel', 'noopener noreferrer');
                        $child->removeAttribute('target');
                    }
                    $clean($child);
                } elseif ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
                    $node->removeChild($child);
                } else {
                    $clean($child);
                }
                $child = $next;
            }
        };
        $clean($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        if ($out === '') {
            $out = htmlspecialchars(strip_tags($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        $cache[$key] = $out;
        return $out;
    }
}
