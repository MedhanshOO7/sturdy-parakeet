<?php

require_once __DIR__ . '/../scr/Markdownlexer.php';
require_once __DIR__ . '/../scr/InlineParser.php';
require_once __DIR__ . '/../scr/MarkdownParser.php';
require_once __DIR__ . '/../scr/HTMLGenerator.php';

$lexer = new MarkdownLexer();
$parser = new MarkdownParser();
$generator = new HTMLGenerator();


// Complete Markdown document
$markdown = <<<'MD'
# MarkBase

This is a **Markdown renderer** with *italic*, ~~removed~~, `inline code`, [OpenAI](https://openai.com "OpenAI website"), and ![logo](https://example.com/logo.png "Project logo").

> Read **carefully**.

- Lexer
- Parser
- **HTML Generator**

1. Write code
2. Test code

---

```php
echo "<MarkBase>";
```
MD;


// Run the complete pipeline
$tokens = $lexer->tokenize($markdown);
$ast = $parser->parse($tokens);
$html = $generator->generate($ast);


// Expected HTML
$expectedHtml = <<<'HTML'
<h1>MarkBase</h1>
<p>This is a <strong>Markdown renderer</strong> with <em>italic</em>, <del>removed</del>, <code>inline code</code>, <a href="https://openai.com" title="OpenAI website">OpenAI</a>, and <img src="https://example.com/logo.png" alt="logo" title="Project logo">.</p>
<blockquote>
<p>Read <strong>carefully</strong>.</p>
</blockquote>
<ul>
<li>Lexer</li>
<li>Parser</li>
<li><strong>HTML Generator</strong></li>
</ul>
<ol>
<li>Write code</li>
<li>Test code</li>
</ol>
<hr>
<pre><code class="language-php">echo &quot;&lt;MarkBase&gt;&quot;;</code></pre>
HTML;

$expectedHtml .= "\n";


// Test 1: Complete Markdown rendering
$passed = 0;
$failed = 0;

echo "=== END-TO-END TESTS ===\n\n";

if ($html === $expectedHtml) {
    echo "[PASS] Complete Markdown rendering\n";
    $passed++;
} else {
    echo "[FAIL] Complete Markdown rendering\n";

    echo "\nExpected HTML:\n";
    echo $expectedHtml;

    echo "\nActual HTML:\n";
    echo $html;

    $failed++;
}


// Test 2: HTML escaping
$securityMarkdown = 'Text with <script>alert("x")</script> and 5 < 10.';

$securityHtml = $generator->generate(
    $parser->parse(
        $lexer->tokenize($securityMarkdown)
    )
);

$expectedSecurityHtml =
    "<p>Text with &lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt; and 5 &lt; 10.</p>\n";

if ($securityHtml === $expectedSecurityHtml) {
    echo "[PASS] HTML special character escaping\n";
    $passed++;
} else {
    echo "[FAIL] HTML special character escaping\n";
    echo "\nExpected:\n$expectedSecurityHtml";
    echo "\nActual:\n$securityHtml";
    $failed++;
}


// Test 3: Empty document
$emptyHtml = $generator->generate([]);

if ($emptyHtml === '') {
    echo "[PASS] Empty document\n";
    $passed++;
} else {
    echo "[FAIL] Empty document\n";
    $failed++;
}


// Generate browser preview
$previewPage = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MarkBase - Markdown Preview</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #f1f5f9;
            color: #1e293b;
            font-family: system-ui, sans-serif;
            line-height: 1.7;
        }

        .markdown-body {
            max-width: 850px;
            margin: auto;
            padding: 48px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        h1, h2, h3, h4, h5, h6 {
            line-height: 1.3;
            margin-top: 1.5em;
        }

        h1 {
            margin-top: 0;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        blockquote {
            margin: 24px 0;
            padding: 4px 20px;
            border-left: 4px solid #94a3b8;
            background: #f8fafc;
            color: #475569;
        }

        pre {
            overflow-x: auto;
            padding: 20px;
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 8px;
        }

        code {
            padding: 2px 5px;
            background: #f1f5f9;
            border-radius: 4px;
            font-family: monospace;
        }

        pre code {
            padding: 0;
            background: transparent;
        }

        a {
            color: #2563eb;
        }

        img {
            max-width: 100%;
        }

        hr {
            margin: 32px 0;
            border: none;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .markdown-body {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <main class="markdown-body">
        {$html}
    </main>
</body>
</html>
HTML;


// Save generated HTML preview
$previewPath = __DIR__ . '/../output.html';

if (file_put_contents($previewPath, $previewPage) !== false) {
    echo "\n[PASS] Browser preview generated: output.html\n";
} else {
    echo "\n[FAIL] Could not generate output.html\n";
    $failed++;
}


// Final summary
echo "\n================================\n";
echo "MarkBase End-to-End Test Summary\n";
echo "================================\n";
echo "Passed: $passed\n";
echo "Failed: $failed\n";
echo "Total:  " . ($passed + $failed) . "\n";

if ($failed > 0) {
    exit(1);
}

echo "\nAll tests passed!\n";
