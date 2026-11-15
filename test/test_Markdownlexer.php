<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';

$lexer = new MarkdownLexer();

$markdown = <<<MD
> First blockquote line
> Second blockquote line

This is a paragraph.

> Another blockquote

# A heading
MD;

$tokens = $lexer->tokenize($markdown);

print_r($tokens);
