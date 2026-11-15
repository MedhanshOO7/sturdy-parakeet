<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';

$lexer = new MarkdownLexer();

$markdown = <<<MD
# Database Systems

This is the first line
and this is the second line.

```php
echo "Hello";
```

This is another paragraph.
MD;

$tokens = $lexer->tokenize($markdown);

print_r($tokens);
