<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';
require_once __DIR__ . '/../scr/MarkdownParser.php';

// Initialize both components
$lexer = new MarkdownLexer();
$parser = new MarkdownParser();

// Test Markdown input
// Test list grouping and flushing
$listMarkdown = <<<MD
- Apple
- Banana
# Fruits
1. First
2. Second
MD;

$listTokens = $lexer->tokenize($listMarkdown);
$listAst = $parser->parse($listTokens);

$expectedListAst = [
    [
        'type' => 'unordered_list',
        'items' => [
            ['type' => 'list_item', 'content' => 'Apple'],
            ['type' => 'list_item', 'content' => 'Banana']
        ]
    ],
    [
        'type' => 'heading',
        'level' => 1,
        'content' => 'Fruits'
    ],
    [
        'type' => 'ordered_list',
        'items' => [
            ['type' => 'list_item', 'content' => 'First'],
            ['type' => 'list_item', 'content' => 'Second']
        ]
    ]
];

if ($listAst === $expectedListAst) {
    echo "PASS: List grouping and flushing works!\n";
} else {
    echo "FAIL: List grouping and flushing failed.\n";
    echo "\nExpected:\n";
    print_r($expectedListAst);

    echo "\nActual:\n";
    print_r($listAst);

    exit(1);
}
