<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';
require_once __DIR__ . '/../scr/MarkdownParser.php';

// Initialize both components
$lexer = new MarkdownLexer();
$parser = new MarkdownParser();

// Test Markdown input
$markdown = <<<MD
# Database Systems

This is a paragraph.

> This is a blockquote.

- Apple
- Banana

1. First item
2. Second item

---

```php
echo "Hello World";
```
MD;

// Pass Markdown through the lexer
$tokens = $lexer->tokenize($markdown);

// Pass tokens through the parser
$ast = $parser->parse($tokens);

// Expected AST
$expected = [
    [
        'type' => 'heading',
        'level' => 1,
        'content' => 'Database Systems'
    ],
    [
        'type' => 'paragraph',
        'content' => 'This is a paragraph containing some text.'
    ],
    [
        'type' => 'heading',
        'level' => 3,
        'content' => 'SQL'
    ]
];

// Compare actual and expected results
if ($ast === $expected) {
    echo "PASS: Heading parsing works correctly!\n";
} else {
    echo "FAIL: Heading parsing failed.\n";

    echo "\nExpected:\n";
    print_r($expected);

    echo "\nActual:\n";
    print_r($ast);

    exit(1);
}
