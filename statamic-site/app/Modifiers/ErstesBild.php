<?php

namespace App\Modifiers;

use Statamic\Modifiers\Modifier;

class ErstesBild extends Modifier
{
    /**
     * {{ content | erstes_bild }} – URL des ersten Bildes im Inhalt
     * (Markdown-Syntax oder gerendertes HTML <img>), sonst null.
     */
    public function index($value, $params, $context)
    {
        $content = (string) $value;

        if (preg_match('/!\[[^\]]*\]\(([^)\s]+)[^)]*\)/', $content, $m)) {
            return $m[1];
        }

        if (preg_match('/<img[^>]+src="([^"]+)"/', $content, $m)) {
            return html_entity_decode($m[1]);
        }

        return null;
    }
}
