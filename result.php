<?php
$text = $_POST['data'] ?? '';
if (!is_string($text) || !mb_check_encoding($text, 'UTF-8')) {
    $text = '';
}
$text = str_replace(["\r\n", "\r"], "\n", $text);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛР10 — Результат анализа</title>
    <style>
        body { max-width: 720px; margin: 24px auto; padding: 0 16px; font-family: sans-serif; }
        .source { color: #234f8c; font-style: italic; white-space: pre-wrap; overflow-wrap: anywhere; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; overflow-wrap: anywhere; }
        th { background: #f0f3f6; }
        th:last-child { white-space: nowrap; }
        .button { display: inline-block; padding: 6px 10px; border: 1px solid; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Результат анализа</h1>

    <?php if ($text === '') { ?>
        <p>Нет текста для анализа</p>
    <?php } else { ?>
        <h2>Исходный текст</h2>
        <div class="source"><?= htmlspecialchars($text) ?></div>

        <?php
        $lowerText = mb_strtolower($text, 'UTF-8');
        $characters = mb_str_split($lowerText, 1, 'UTF-8');
        $characterCounts = array_count_values($characters);

        $wordCount = preg_match_all('/\p{L}+/u', $lowerText, $matches);
        $wordCounts = array_count_values($matches[0]);

        uksort($wordCounts, function ($first, $second) {
            return strcmp(str_replace('ё', 'её', $first), str_replace('ё', 'её', $second));
        });

        $statistics = [
            'Символы (включая пробелы)' => mb_strlen($text, 'UTF-8'),
            'Буквы' => preg_match_all('/\p{L}/u', $text),
            'Строчные буквы' => preg_match_all('/\p{Ll}/u', $text),
            'Заглавные буквы' => preg_match_all('/\p{Lu}/u', $text),
            'Знаки препинания' => preg_match_all('/\p{P}/u', $text),
            'Цифры' => preg_match_all('/\p{Nd}/u', $text),
            'Слова' => $wordCount
        ];

        $characterNames = [' ' => 'Пробел', "\n" => 'Перенос строки', "\t" => 'Табуляция'];
        ?>

        <h2>Информация о тексте</h2>
        <table>
            <tr><th>Показатель</th><th>Количество</th></tr>
            <?php foreach ($statistics as $label => $count) { ?>
                <tr><td><?= $label ?></td><td><?= $count ?></td></tr>
            <?php } ?>
            <tr><th>Символ (без учёта регистра)</th><th>Вхождения</th></tr>
            <?php foreach ($characterCounts as $character => $count) { ?>
                <tr><td><?= htmlspecialchars($characterNames[$character] ?? $character) ?></td><td><?= $count ?></td></tr>
            <?php } ?>
            <tr><th>Слово</th><th>Вхождения</th></tr>
            <?php foreach ($wordCounts as $word => $count) { ?>
                <tr><td><?= htmlspecialchars($word) ?></td><td><?= $count ?></td></tr>
            <?php } ?>
        </table>
    <?php } ?>

    <p><a class="button" href="index.html">Другой анализ</a></p>
</body>
</html>
