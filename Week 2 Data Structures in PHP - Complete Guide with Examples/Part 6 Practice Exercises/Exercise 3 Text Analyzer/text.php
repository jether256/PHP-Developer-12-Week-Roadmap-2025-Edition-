<?php
// Write a function that:
// 1. Takes a string as input
// 2. Returns the most common word
// 3. Returns the number of unique words
// 4. Checks if it's a palindrome (ignoring spaces and case)

// Your code here...










function analyzeText($text) {
    // Convert to lowercase and split into words
    $words = str_word_count(strtolower($text), 1);
    $word_count = array_count_values($words);
    arsort($word_count);
    
    $most_common = key($word_count);
    $unique_words = count($word_count);
    
    // Check palindrome (remove non-alphanumeric)
    $clean = preg_replace('/[^a-z0-9]/', '', strtolower($text));
    $is_palindrome = ($clean === strrev($clean));
    
    return [
        'most_common_word' => $most_common,
        'unique_words' => $unique_words,
        'is_palindrome' => $is_palindrome
    ];
}

// Test
$result = analyzeText("A man a plan a canal panama");
print_r($result);
?>