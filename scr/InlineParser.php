<?php

class InlineParser
{
    public function parse(string $text): array
    {
        $nodes = [];

        /**** 
         * for bold text we need ast like following  
         *
         * Hello **World I'm medhansh** text."
         * 
         * hello -> text node
         * World I'm medhansh -> strong_emphasis node
         * text. -> text node
         */

        $text = 'Hello **world**, welcome!';

        preg_match_all(
            '/(\*\*|__)(.+?)\1/',

            /*** 
             * (\*\*|__) capture group for both ** and __ 
             *  (.+?) capture group for the text inside the bold markers
             * \1 backreference to the first capture group to ensure matching closing markers
             */

            $text,
            $matches,
            PREG_OFFSET_CAPTURE // thiw will giev us the position of the match in the string
        );

        // Get the complete bold match
        $fullMatch = $matches[0][0][0];

        // Get its starting position
        $startPosition = $matches[0][0][1];

        // Calculate where the bold match ends
        $endPosition = $startPosition + strlen($fullMatch);

        // Extract the remaining text
        $remainingText = substr($text, $endPosition);

        $beforeText = substr($text, 0, $startPosition);

        if ($beforeText !== '') {
            $nodes[] = [
                'type' => 'text',
                'content' => $beforeText
            ];
        }
        $boldContent = $matches[2][0][0];

        $nodes[] = [
            'type' => 'strong_emphasis',
            'children' => [
                [
                    'type' => 'text',
                    'content' => $boldContent
                ]
            ]
        ];

        if ($remainingText !== '') {
            $nodes[] = [
                'type' => 'text',
                'content' => $remainingText
            ];
        }

        return $nodes;
    }
}
