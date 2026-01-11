<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результаты анализа</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            position: relative;
            padding-bottom: 15px;
        }
        h1:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #f093fb, #f5576c);
        }
        .src_text {
            background: #f8f9ff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border-left: 5px solid #667eea;
            font-style: italic;
            color: #444;
            line-height: 1.5;
        }
        .src_error {
            background: #ffeaea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border-left: 5px solid #f5576c;
            color: #c33;
            text-align: center;
            font-weight: 500;
        }
        .section {
            margin: 35px 0;
        }
        .section h2 {
            color: #444;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e0e0e0;
            font-size: 20px;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 15px 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        th {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border: none;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:nth-child(even) {
            background: #f9f9ff;
        }
        tr:hover {
            background: #f0f4ff;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .back-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> Результаты анализа</h1>
        
        <?php
        if(isset($_POST['data']) && trim($_POST['data'])) {
            $inputText = $_POST['data'];
            echo '<div class="src_text"><strong>Исходный текст:</strong><br>' . htmlspecialchars($inputText) . '</div>';
            test_it($inputText);
        } else {
            echo '<div class="src_error"> Нет текста для анализа</div>';
        }
        
        function test_it($text) {
            $use_mb = function_exists('mb_strlen');
            
            if ($use_mb) {
                $text_lower = mb_strtolower($text, 'UTF-8');
                $text_length = mb_strlen($text, 'UTF-8');
                $digits = array('0','1','2','3','4','5','6','7','8','9');
                $russian_lower = 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя';
                $russian_upper = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ';
                $english_lower = 'abcdefghijklmnopqrstuvwxyz';
                $english_upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                $punctuation = array('.', ',', '!', '?', ':', ';', '-', '(', ')', '"', "'", '«', '»', '–', '…');
                
                $letter_count = $lowercase_count = $uppercase_count = $digit_count = $punctuation_count = 0;
                $current_word = '';
                $words = array();
                //перебор символов
                for ($i = 0; $i < $text_length; $i++) {
                    $char = mb_substr($text, $i, 1, 'UTF-8');
                    
                    if (in_array($char, $digits)) {
                        $digit_count++;
                    } elseif (mb_strpos($russian_lower . $english_lower, $char, 0, 'UTF-8') !== false) {
                        $letter_count++; $lowercase_count++;
                    } elseif (mb_strpos($russian_upper . $english_upper, $char, 0, 'UTF-8') !== false) {
                        $letter_count++; $uppercase_count++;
                    } elseif (in_array($char, $punctuation)) {
                        $punctuation_count++;
                    }
                    //выделение слов в тексте
                    $is_word_separator = $char == ' ' || $char == "\n" || $char == "\t" || 
                                        $char == "\r" || in_array($char, $punctuation);
                    
                    if ($is_word_separator || $i == $text_length - 1) {
                        if ($i == $text_length - 1 && !$is_word_separator) {
                            $current_word .= $char;
                        }
                        
                        if (!empty(trim($current_word))) {
                            $word = trim($current_word);
                            $words[$word] = isset($words[$word]) ? $words[$word] + 1 : 1;
                            $current_word = '';
                        }
                    } else {
                        $current_word .= $char;
                    }
                }
                //последнее слово
                if (!empty(trim($current_word))) {
                    $word = trim($current_word);
                    $words[$word] = isset($words[$word]) ? $words[$word] + 1 : 1;
                }
                
                $word_count = count($words);
            } else {
                $text_cp1251 = iconv("UTF-8", "CP1251//IGNORE", $text);
                $digits = array('0','1','2','3','4','5','6','7','8','9');
                $lowercase_letters = $uppercase_letters = array();
                
                for ($i = 97; $i <= 122; $i++) $lowercase_letters[chr($i)] = true;
                for ($i = 65; $i <= 90; $i++) $uppercase_letters[chr($i)] = true;
                for ($i = 224; $i <= 255; $i++) { if ($i == 240) $i++; $lowercase_letters[chr($i)] = true; }
                $lowercase_letters[chr(184)] = true;
                for ($i = 192; $i <= 223; $i++) $uppercase_letters[chr($i)] = true;
                $uppercase_letters[chr(168)] = true;
                
                $punctuation = array('.'=>true,','=>true,'!'=>true,'?'=>true,':'=>true,';'=>true,'-'=>true,
                                   '('=>true,')'=>true,'"'=>true,"'"=>true,'«'=>true,'»'=>true,'–'=>true,'…'=>true);
                
                $letter_count = $lowercase_count = $uppercase_count = $digit_count = $punctuation_count = 0;
                $current_word = '';
                $words = array();
                
                for ($i = 0; $i < strlen($text_cp1251); $i++) {
                    $char = $text_cp1251[$i];
                    
                    if (in_array($char, $digits)) {
                        $digit_count++;
                    } elseif (isset($lowercase_letters[$char])) {
                        $letter_count++; $lowercase_count++;
                    } elseif (isset($uppercase_letters[$char])) {
                        $letter_count++; $uppercase_count++;
                    } elseif (isset($punctuation[$char])) {
                        $punctuation_count++;
                    }
                    
                    if ($char == ' ' || $char == "\n" || $char == "\t" || $char == "\r" || 
                        isset($punctuation[$char]) || $i == strlen($text_cp1251) - 1) {
                        
                        if ($i == strlen($text_cp1251) - 1 && !isset($punctuation[$char]) && 
                            $char != ' ' && $char != "\n" && $char != "\t" && $char != "\r") {
                            $current_word .= $char;
                        }
                        
                        if (!empty(trim($current_word))) {
                            $word = trim(iconv("CP1251", "UTF-8//IGNORE", $current_word));
                            $words[$word] = isset($words[$word]) ? $words[$word] + 1 : 1;
                            $current_word = '';
                        }
                    } else {
                        $current_word .= $char;
                    }
                }
                
                if (!empty(trim($current_word))) {
                    $word = trim(iconv("CP1251", "UTF-8//IGNORE", $current_word));
                    $words[$word] = isset($words[$word]) ? $words[$word] + 1 : 1;
                }
                
                $word_count = count($words);
                $text_length = strlen($text_cp1251);
            }
            


            //подсчет частоты символов
            $symbols_count = test_symbs($text);
            
            echo '<div class="section"><h2>Основная статистика</h2>';
            echo '<table>';
            echo '<tr><th>Параметр</th><th>Значение</th></tr>';
            echo '<tr><td>Количество символов</td><td>' . ($use_mb ? $text_length : $text_length) . '</td></tr>';
            echo '<tr><td>Количество букв</td><td>' . $letter_count . '</td></tr>';
            echo '<tr><td>Строчные буквы</td><td>' . $lowercase_count . '</td></tr>';
            echo '<tr><td>Заглавные буквы</td><td>' . $uppercase_count . '</td></tr>';
            echo '<tr><td>Знаки препинания</td><td>' . $punctuation_count . '</td></tr>';
            echo '<tr><td>Цифры</td><td>' . $digit_count . '</td></tr>';
            echo '<tr><td>Количество слов</td><td>' . $word_count . '</td></tr>';
            echo '</table></div>';
            








            //вывод частота символов
            echo '<div class="section"><h2>Частота символов</h2>';
            echo '<table><tr><th>Символ</th><th>Количество</th></tr>';
            ksort($symbols_count);
            foreach ($symbols_count as $char => $count) {
                if ($char == ' ' || $char == "\n" || $char == "\t" || $char == "\r") {
                    $display_char = $char == ' ' ? 'Пробел' : ($char == "\n" ? 'Перенос' : ($char == "\t" ? 'Табуляция' : 'Возврат'));
                } else {
                    $display_char = htmlspecialchars($char);
                }
                echo '<tr><td>' . $display_char . '</td><td>' . $count . '</td></tr>';
            }
            echo '</table></div>';
            







            //вывод слова в тексте
            echo '<div class="section"><h2>Слова в тексте</h2>';
            echo '<table><tr><th>Слово</th><th>Встречается</th></tr>';
            ksort($words);
            foreach ($words as $word => $count) {
                echo '<tr><td>' . htmlspecialchars($word) . '</td><td>' . $count . '</td></tr>';
            }
            echo '</table></div>';
        }
        
        function test_symbs($text) {
            $use_mb = function_exists('mb_strlen');
            
            if ($use_mb) {
                $text_lower = mb_strtolower($text, 'UTF-8');
                $text_length = mb_strlen($text_lower, 'UTF-8');
                $symbols = array();
                for ($i = 0; $i < $text_length; $i++) {
                    $char = mb_substr($text_lower, $i, 1, 'UTF-8');
                    $symbols[$char] = isset($symbols[$char]) ? $symbols[$char] + 1 : 1;
                }
            } else {
                $text_lower = strtolower($text);
                $text_cp1251 = iconv("UTF-8", "CP1251//IGNORE", $text_lower);
                $symbols = array();
                for ($i = 0; $i < strlen($text_cp1251); $i++) {
                    $char = $text_cp1251[$i];
                    $symbols[$char] = isset($symbols[$char]) ? $symbols[$char] + 1 : 1;
                }
            }
            return $symbols;
        }
        ?>
        
        <a href="index.html" class="back-link">← Новый анализ</a>
        
        <div class="footer">
            Лабораторная работа №10 | Анализ текста | UTF-8
        </div>
    </div>
</body>
</html>