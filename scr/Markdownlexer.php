<?php

class MarkdownLexer
{
    /* 
            * TODO: heading
            * '/^(#{1,6})\s+(.+)$/' 
            *
            * ^ start of liem 
            * (#{1,6}) capture group 
            * \s+ tab space or multiple whitespaces 
            * (.) capture group, for Universal - \n 
            * $ end of line 
            *
            * TODO: code blocks
            * ^```(\w+)? 
            *
            * ^ start of the line 
            * ``` match this 
            * () capture group 
            * \w+ word(s) 
            * ? optional 
            */


    private array $rules = [
        'HEADING' => '/^(#{1,6})\s+(.+)$/',
        'FENCE'   => '/^```(\w+)?\s*$/'
    ];
    public function tokenize(string $markdown): array
    {
        $lines = explode("\n", $markdown);
        $tokens = [];
        foreach ($lines as $line) {
            $matched = false;
            // now matching the lines with the rules 
            foreach ($this->rules as $tokenType => $pattern) {
                // if the rule is matched 
                if (preg_match($pattern, $line, $matches)) {
                    $matched = true;

                    $token = array(
                        'type' => $tokenType,
                        'matches' => $matches
                    );

                    array_push($tokens, $token);

                    break;
                }
            }

            //check if it is not matched 
            if ($matched == false) {
                //mark it as unknown 
                $token = array(
                    'type' => 'UNKNOWN',
                    "content" => $line
                );

                array_push($tokens,$token);
            }
        }
        return $tokens;
    }
}
