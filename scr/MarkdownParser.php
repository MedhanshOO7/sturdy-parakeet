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
            // Convert tokens into AST nodes
            if ($token['type'] === 'HEADING') {
                // auto aappend
                $ast[] = [
                    'type' => 'heading',
                    'level' => strlen($token['matches'][1]),
                    'content' => $token['matches'][2]
                ];
            }

            if ($token['type'] === 'PARAGRAPH') {
                $ast[] = [
                    'type' => 'paragraph',
                    'content' => $token['content']
                ];
            }

            if ($token['type'] === 'CODE_BLOCK') {
                $ast[] = [
                    'type' => 'code_block',
                    'language' => $token['language'],
                    'content' => $token['content']
                ];
            }

        }

        return $ast;
    }
}
