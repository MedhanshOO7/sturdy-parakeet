<?php

class MarkdownParser
{

    public function parse(string $markdown): array
    {
        # code...
        $lines = explode("\n", $markdown);
        $ast = [];
        foreach ($lines as $index => $line) {
            # code...


            echo "Line $index: $line\n";

            /* Approach-1: Crappy
            if (str_starts_with($line, "######")) {
                echo "This is a Heading-6";
            } else if (str_starts_with($line, "#####")) {
                echo "This is a Heading-5";
            } else if (str_starts_with($line, "####")) {
                echo "This is a Heading-4";
            } else if (str_starts_with($line, "###")) {
                echo "This is a Heading-3";
            } else if (str_starts_with($line, "##")) {
                echo "This is a Heading-2";
            } else if (str_starts_with($line, "#")) {
                echo "This is a Heading-1";
            }
        */

            /* 
            * Heading syntax 
            * #{1-6} string
            * ------ ------
            * pound whitespace string to display 
            *
            * ## Heading-2
            *
            * '/^(#{1,6})\s+(.+)$/' 
            *
            * ^ start of liem 
            * (#{1,6}) capture group 
            * \s+ tab space or multiple whitespaces 
            * (.) capture group, for Universal - \n 
            * $ end of line 
            */
            //TODO: Match headings
            if (preg_match('/^(#{1,6})\s+(.+)$/', $line, $matches)) {
                // Extract heading information
                /*
                * line = ### hello world 
                *   $matches[0]	### Hello World	Entire match
                    $matches[1]	###	Heading markers
                    $matches[2]	Hello World	Heading text
                */
                $lcl = [
                    "type" => "heading",
                    "level" => strlen($matches[1]),
                    "content" => $matches[2]
                ];

                array_push($ast,$lcl);
            }

            //TODO : Match Fenced code blocks 
            /*
            * ```language_name  
            * Some text in here 
            * ```
            *
            * ^```(\w+)? 
            * ^ start of the line 
            * ``` match this 
            * () capture group 
            * \w+ word(s) 
            * ? optional 
            *
            *
            */
        }
        return [];
    }
}
