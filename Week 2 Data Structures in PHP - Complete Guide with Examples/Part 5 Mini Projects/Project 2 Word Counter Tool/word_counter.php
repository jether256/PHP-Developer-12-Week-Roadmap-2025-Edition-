<?php
$analysis = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['text'])) {
    $text = $_POST['text'];
    
    // Basic statistics
    $char_count = strlen($text);
    $char_count_no_spaces = strlen(str_replace(' ', '', $text));
    $word_count = str_word_count($text);
    $sentence_count = preg_match_all('/[.!?]+/', $text, $matches);
    $sentence_count = $sentence_count ? $sentence_count : 0;
    
    // Word frequency
    $words = str_word_count(strtolower($text), 1);
    $word_frequency = array_count_values($words);
    arsort($word_frequency);
    $top_words = array_slice($word_frequency, 0, 10, true);
    
    // Character frequency
    $chars = str_split(strtolower(preg_replace('/[^a-z]/', '', $text)));
    $char_frequency = array_count_values($chars);
    arsort($char_frequency);
    
    // Longest word
    $longest_word = '';
    foreach ($words as $word) {
        if (strlen($word) > strlen($longest_word)) {
            $longest_word = $word;
        }
    }
    
    // Reading time (average 200 words per minute)
    $reading_time = ceil($word_count / 200);
    
    $analysis = [
        'text' => $text,
        'char_count' => $char_count,
        'char_count_no_spaces' => $char_count_no_spaces,
        'word_count' => $word_count,
        'sentence_count' => $sentence_count,
        'top_words' => $top_words,
        'char_frequency' => $char_frequency,
        'longest_word' => $longest_word,
        'reading_time' => $reading_time
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Word Counter Tool</title>
    <style>
        body { font-family: Arial; max-width: 900px; margin: 0 auto; padding: 20px; }
        textarea { width: 100%; padding: 10px; font-size: 14px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .stat-card { background: #f8f9fa; padding: 15px; border-radius: 5px; text-align: center; }
        .stat-number { font-size: 32px; font-weight: bold; color: #007bff; }
        .analysis-section { margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 5px; }
        .word-list { display: flex; flex-wrap: wrap; gap: 10px; }
        .word-tag { background: #007bff; color: white; padding: 5px 10px; border-radius: 3px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>📊 Word Counter Tool</h1>
    
    <form method="POST">
        <textarea name="text" rows="10" placeholder="Enter your text here..."><?php echo isset($analysis) ? htmlspecialchars($analysis['text']) : ''; ?></textarea>
        <br><br>
        <button type="submit">Analyze Text</button>
    </form>
    
    <?php if ($analysis): ?>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $analysis['char_count']; ?></div>
                <div>Characters</div>
                <small>(<?php echo $analysis['char_count_no_spaces']; ?> without spaces)</small>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $analysis['word_count']; ?></div>
                <div>Words</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $analysis['sentence_count']; ?></div>
                <div>Sentences</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $analysis['reading_time']; ?></div>
                <div>min read</div>
            </div>
        </div>
        
        <div class="analysis-section">
            <h3>📝 Text Analysis</h3>
            <p><strong>Longest word:</strong> <?php echo $analysis['longest_word']; ?></p>
        </div>
        
        <div class="analysis-section">
            <h3>🔥 Top 10 Most Frequent Words</h3>
            <div class="word-list">
                <?php foreach ($analysis['top_words'] as $word => $count): ?>
                    <span class="word-tag"><?php echo $word; ?> (<?php echo $count; ?>)</span>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="analysis-section">
            <h3>🔤 Character Frequency</h3>
            <table>
                <tr><th>Character</th><th>Count</th></tr>
                <?php 
                $display_chars = array_slice($analysis['char_frequency'], 0, 15, true);
                foreach ($display_chars as $char => $count): ?>
                    <tr>
                        <td><strong><?php echo $char; ?></strong></td>
                        <td><?php echo $count; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</body>
</html>