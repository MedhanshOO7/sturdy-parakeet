<?php

class MarkdownParser
{
    //
    //     public function parse(string $markdown): array
    //     {
    //         # code...
    //         $lines = explode("\n", $markdown);
    //         $ast = [];
    //         foreach ($lines as $index => $line) {
    //             # code...
    //
    //
    //             echo "Line $index: $line\n";
    //
    //             /* Approach-1: Crappy
    //             if (str_starts_with($line, "######")) {
    //                 echo "This is a Heading-6";
    //             } else if (str_starts_with($line, "#####")) {
    //                 echo "This is a Heading-5";
    //             } else if (str_starts_with($line, "####")) {
    //                 echo "This is a Heading-4";
    //             } else if (str_starts_with($line, "###")) {
    //                 echo "This is a Heading-3";
    //             } else if (str_starts_with($line, "##")) {
    //                 echo "This is a Heading-2";
    //             } else if (str_starts_with($line, "#")) {
    //                 echo "This is a Heading-1";
    //             }
    //         */
    //
    //             //TODO: Match headings
    //             if (preg_match('/^(#{1,6})\s+(.+)$/', $line, $matches)) {
    //                 // Extract heading information
    //                 /*
    //                 * line = ### hello world 
    //                 *   $matches[0]	### Hello World	Entire match
    //                     $matches[1]	###	Heading markers
    //                     $matches[2]	Hello World	Heading text
    //                 */
    //                 $lcl = [
    //                     "type" => "heading",
    //                     "level" => strlen($matches[1]),
    //                     "content" => $matches[2]
    //                 ];
    //
    //                 array_push($ast, $lcl);
    //             }
    //
    //             //TODO : Match Fenced code blocks 
    //             /*
    //             * ```language_name  
    //             * Some text in here 
    //             * ```
    //             *
    //             * ^```(\w+)? 
    //             * ^ start of the line 
    //             * ``` match this 
    //             * () capture group 
    //             * \w+ word(s) 
    //             * ? optional 
    //             *
    //             *
    //             */
    //             if (preg_match('^```(\w+)?', $line, $matches)) {
    //                 $insideCodeBlock = false;
    //                 $codeLanguage = 'text';
    //
    //             }
    //         }
    //         return [];
    //     }
    // }
    //


    public function parse(array $tokens): array
    {
        $ast = [];

        foreach ($tokens as $token) {

            switch ($token['type']) {

                // Heading
                case 'HEADING':
                    $ast[] = [
                        'type' => 'heading',
                        'level' => strlen($token['matches'][1]),
                        'content' => $token['matches'][2]
                    ];
                    break;

                // Paragraph
                case 'PARAGRAPH':
                    $ast[] = [
                        'type' => 'paragraph',
                        'content' => $token['content']
                    ];
                    break;

                // Fenced code block
                case 'CODE_BLOCK':
                    $ast[] = [
                        'type' => 'code_block',
                        'language' => $token['language'],
                        'content' => $token['content']
                    ];
                    break;

                // Blockquote
                case 'BLOCKQUOTE':
                    $ast[] = [
                        'type' => 'blockquote',
                        'content' => $token['content']
                    ];
                    break;

                // Unordered list item
                case 'UNORDERED_LIST':
                    $ast[] = [
                        'type' => 'unordered_list_item',
                        'marker' => $token['matches'][1],
                        'content' => $token['matches'][2]
                    ];
                    break;

                // Ordered list item
                case 'ORDERED_LIST':
                    $ast[] = [
                        'type' => 'ordered_list_item',
                        'marker' => $token['matches'][1],
                        'content' => $token['matches'][2]
                    ];
                    break;

                // Horizontal rule
                case 'HORIZONTAL_RULE':
                    $ast[] = [
                        'type' => 'horizontal_rule'
                    ];
                    break;

                // Blank lines do not need AST nodes
                case 'BLANK_LINE':
                    break;
            }
        }

        return $ast;
    }
}
