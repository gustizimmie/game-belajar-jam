<?php
// Fungsi bantu untuk game belajar jam

/**
 * Mengacak array soal
 */
function shuffleQuestions($questions) {
    shuffle($questions);
    return $questions;
}

/**
 * Mengambil soal sesuai level dan jumlah yang dibutuhkan
 */
function getQuestionsByLevel($level, $count) {
    // Mengakses variabel $questions dari GLOBALS
    $questions = $GLOBALS['questions'];
    
    if (!isset($questions[$level])) {
        return [];
    }
    
    $levelQuestions = $questions[$level];
    shuffle($levelQuestions);
    
    return array_slice($levelQuestions, 0, $count);
}

/**
 * Mengacak pilihan jawaban
 */
function shuffleOptions($options) {
    shuffle($options);
    return $options;
}

/**
 * Menghitung skor berdasarkan jawaban benar
 */
function calculateScore($correctAnswers, $totalQuestions) {
    if ($totalQuestions == 0) {
        return 0;
    }
    return ($correctAnswers / $totalQuestions) * 100;
}

/**
 * Menyimpan skor ke file JSON
 */
function saveScore($name, $score) {
    // Validasi input
    $name = trim(strip_tags(htmlspecialchars($name, ENT_QUOTES, 'UTF-8')));
    $score = (float)$score;
    
    // Validasi nama tidak boleh kosong
    if (empty($name)) {
        return false;
    }
    
    // Validasi nama tidak terlalu panjang
    if (strlen($name) > 50) {
        return false;
    }
    
    // Baca data skor yang sudah ada
    $scores = [];
    if (file_exists(SCORE_FILE)) {
        $jsonContent = file_get_contents(SCORE_FILE);
        if ($jsonContent !== false) {
            $scores = json_decode($jsonContent, true);
            if ($scores === null) {
                $scores = [];
            }
        }
    }
    
    // Tambahkan skor baru
    $level = isset($_SESSION['game']['level']) ? $_SESSION['game']['level'] : 'unknown';
    $totalQuestions = isset($_SESSION['game']['total_questions']) ? $_SESSION['game']['total_questions'] : 0;
    $correctAnswers = isset($_SESSION['game']['question_scores']) ? array_filter($_SESSION['game']['question_scores'], function($val) { return $val > 0; }) : 0;
    $accuracy = $totalQuestions > 0 ? (count($correctAnswers) / $totalQuestions) * 100 : 0;
    
    $scores[] = [
        'name' => $name,
        'score' => $score,
        'level' => $level,
        'accuracy' => $accuracy, // Tambahkan akurasi
        'date' => date('Y-m-d H:i:s')
    ];
    
    // Urutkan berdasarkan skor tertinggi
    usort($scores, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });
    
    // Batasi jumlah skor yang disimpan (misalnya hanya 10 skor teratas)
    $scores = array_slice($scores, 0, 10);
    
    // Simpan kembali ke file
    $jsonContent = json_encode($scores, JSON_PRETTY_PRINT);
    return file_put_contents(SCORE_FILE, $jsonContent) !== false;
}

/**
 * Membaca skor dari file JSON
 */
function getScores($level = null) {
    $scores = [];
    if (file_exists(SCORE_FILE)) {
        $jsonContent = file_get_contents(SCORE_FILE);
        if ($jsonContent !== false) {
            $scores = json_decode($jsonContent, true);
            if ($scores === null) {
                $scores = [];
            }
        }
    }
    
    // Filter berdasarkan level jika level ditentukan
    if ($level !== null) {
        $scores = array_filter($scores, function($score) use ($level) {
            return isset($score['level']) && $score['level'] === $level;
        });
    }
    
    // Hapus duplikat berdasarkan kombinasi name, score, dan date
    $unique_scores = [];
    $seen = [];
    foreach ($scores as $score) {
        $key = $score['name'] . '_' . $score['score'] . '_' . $score['date'];
        if (!in_array($key, $seen)) {
            $seen[] = $key;
            $unique_scores[] = $score;
        }
    }
    $scores = $unique_scores;
    
    // Urutkan berdasarkan skor tertinggi
    usort($scores, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });
    
    return $scores;
}

/**
 * Mendapatkan skor tertinggi berdasarkan level
 */
function getScoresByLevel($level, $limit = 10) {
    $scores = getScores($level);
    return array_slice($scores, 0, $limit);
}

/**
 * Mendapatkan skor tertinggi keseluruhan (semua level)
 */
function getAllScores($limit = 10) {
    $scores = getScores();
    return array_slice($scores, 0, $limit);
}

/**
 * Mendapatkan skor tertinggi
 */
function getTopScores($limit = 10) {
    $scores = getScores();
    
    // Urutkan berdasarkan skor tertinggi
    usort($scores, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });
    
    return array_slice($scores, 0, $limit);
}

/**
 * Memvalidasi jawaban pengguna
 */
function validateAnswer($userAnswer, $correctAnswer) {
    return trim($userAnswer ?? '') === trim($correctAnswer ?? '');
}

/**
 * Menghasilkan soal membaca jam
 */
function generateQuestion() {
    // Jam acak antara 1-12 (untuk 12 jam format)
    $hour = rand(1, 12);
    
    // Menit acak dalam kelipatan 5 (untuk memudahkan)
    $minutes = rand(0, 11) * 5;
    
    // Format jam dengan leading zero jika perlu
    $formatted_hour = sprintf("%02d", $hour);
    $formatted_minute = sprintf("%02d", $minutes);
    
    $time = $formatted_hour . ':' . $formatted_minute;
    
    // Buat pilihan jawaban
    $options = [$time];
    
    // Tambahkan pilihan jawaban acak lainnya
    for ($i = 0; $i < 3; $i++) {
        $rand_hour = rand(1, 12);
        $rand_minute = rand(0, 11) * 5;
        $rand_time = sprintf("%02d", $rand_hour) . ':' . sprintf("%02d", $rand_minute);
        
        // Pastikan jawaban tidak sama dengan jawaban benar
        if (!in_array($rand_time, $options)) {
            $options[] = $rand_time;
        }
    }
    
    // Acak urutan pilihan jawaban
    shuffle($options);
    
    return [
        'time' => $time,
        'correct_answer' => $time,
        'options' => $options
    ];
}
