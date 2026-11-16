<?php

require_once __DIR__ . '/../scr/InlineParser.php';

$parser = new InlineParser();

$text = 'This is **bold** text.';

$actual = $parser->parse($text);

$expected = [
    [
        'type' => 'text',
        'content' => 'This is '
    ],
    [
        'type' => 'strong_emphasis',
        'children' => [
            [
                'type' => 'text',
                'content' => 'bold'
            ]
        ]
    ],
    [
        'type' => 'text',
        'content' => ' text.'
    ]
];

if ($actual === $expected) {
    echo "PASS: Bold parsing works!\n";
} else {
    echo "FAIL: Bold parsing failed.\n";
    echo "\nExpected:\n";
    print_r($expected);

    echo "\nActual:\n";
    print_r($actual);

    exit(1);
}
