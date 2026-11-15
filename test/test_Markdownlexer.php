<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';

$lexer = new MarkdownLexer();

$markdown = <<<MD
# Database Systems

```php
echo "Hello";
echo "World";

# This is not a heading
```

## SQL
MD;

$tokens = $lexer->tokenize($markdown);

print_r($tokens);
