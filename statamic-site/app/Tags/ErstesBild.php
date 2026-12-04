<?php

namespace App\Tags;

use Statamic\Tags\Tags;

class ErstesBild extends Tags
{
    /**
     * {{ erstes_bild :content="content" }} – URL des ersten Markdown-Bildes im Inhalt.
     */
    public function index()
    {
        $content = (string) $this->params->get('content', '');

        if (preg_match('/!\[[^\]]*\]\(([^)\s]+)[^)]*\)/', $content, $m)) {
            return $m[1];
        }

        return null;
    }
}
