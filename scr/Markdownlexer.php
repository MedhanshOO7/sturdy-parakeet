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
            foreach ($this->rules as $tokenType => $pattern) {

            }
        }
        return [];
    }
}
