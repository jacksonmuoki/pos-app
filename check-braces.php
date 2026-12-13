<?php
$file = 'routes/tenant.php';
$tokens = token_get_all(file_get_contents($file));
$stack = [];

foreach ($tokens as $token) {
    if (is_array($token)) {
        if (in_array($token[0], [T_COMMENT, T_DOC_COMMENT, T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE])) {
            continue;
        }
        $text = $token[1];
        $line = $token[2];
    } else {
        $text = $token;
        $line = null;
    }

    if ($text === '{') {
        $stack[] = $line;
    } elseif ($text === '}') {
        array_pop($stack);
    }
}

echo "Unclosed opening braces:\n";
print_r($stack);
