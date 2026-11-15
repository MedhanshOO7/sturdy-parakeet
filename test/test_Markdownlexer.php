<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';

$lexer = new MarkdownLexer();

$markdown = <<<MD
# Database Systems

This is a paragraph.

## SQL
MD;

$tokens = $lexer->tokenize($markdown);

print_r($tokens);
