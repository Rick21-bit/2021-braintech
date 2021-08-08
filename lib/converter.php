<?php

function articleToHtml($text){
    // simple formatting for article text
    $text = e($text);

    $lines = explode("\n", $text);
    $html = "";
    $inList = false;

    foreach($lines as $line){
        $trimmed = trim($line);

        if($trimmed === ""){
            if($inList){
                $html .= "</ul>";
                $inList = false;
            }
            $html .= "<br>";
            continue;
        }

        if(preg_match('/^#{1,6}\s+(.+)$/', $trimmed, $matches)){
            $level = strlen($matches[0]) - strlen($matches[1]) - 1;
            $html .= "<h$level>" . $matches[1] . "</h$level>";
            continue;
        }

        if(preg_match('/^-\s+(.+)$/', $trimmed, $matches)){
            if(!$inList){
                $html .= "<ul>";
                $inList = true;
            }
            $html .= "<li>" . $matches[1] . "</li>";
            continue;
        }

        if($inList){
            $html .= "</ul>";
            $inList = false;
        }

        if(preg_match('/^\*\*(.+?)\*\*$/', $trimmed, $matches) || preg_match('/^\*\*(.+?)\*\*\s*/', $trimmed, $matches)){
            $html .= "<p><strong>" . $matches[1] . "</strong></p>";
            continue;
        }

        $html .= "<p>$trimmed</p>";
    }

    if($inList){
        $html .= "</ul>";
    }

    return $html;
}
