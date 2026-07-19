<?php
require_once '../config/config.php';
require_once '../includes/helpers.php';

// Inisialisasi session
session_start();

// Pastikan permainan telah selesai
if (!isset($_SESSION['game']) || $_SESSION['game']['current_question'] < $_SESSION['game']['total_questions']) {
    header('Location: index.php');
    exit;
}

$game = $_SESSION['game'];

// Hitung skor akhir berdasarkan sistem baru
$totalPossibleScore = 0;
foreach ($game['question_scores'] as $score) {
    $totalPossibleScore += 20; // Skor maksimum per soal adalah 20 (10 * 2)
}
$finalScore = $totalPossibleScore > 0 ? ($game['score'] / $totalPossibleScore) * 100 : 0;

// Hitung akurasi
$correctAnswers = 0;
foreach ($game['question_scores'] as $score) {
    if ($score > 0) {
        $correctAnswers++;
    }
}

// Proses penyimpanan skor jika form disubmit
$message = '';
if ($_POST && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    
    // Validasi nama
    if (empty($name)) {
        $message = 'Nama harus diisi!';
    } else {
        // Simpan skor
        if (saveScore($name, $finalScore)) {
            $message = 'Skor berhasil disimpan!';
            // Hapus sesi permainan setelah menyimpan skor
            unset($_SESSION['game']);
        } else {
            $message = 'Terjadi kesalahan saat menyimpan skor.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Hasil Permainan - <?php echo APP_NAME; ?></title>
    <style>
        .links {
    margin-top: 30px;
    display: grid;
    grid-template-columns: 1fr auto 1fr; /* tengah auto, kiri/kanan mengisi sisa agar tombol tengah tepat di tengah */
    align-items: center;
    justify-items: center; /* pusatkan tiap tombol di sel grid */
    column-gap: 15px;
    max-width: 600px;   /* batasi lebar grid */
    margin-left: auto;
    margin-right: auto; /* biar tetap di tengah */
}
        .container{
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 95%;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.2); /* putih transparan (20%) */
            backdrop-filter: blur(10px);        /* efek blur pada background */
             -webkit-backdrop-filter: blur(10px); /* untuk Safari */
            border: 1px solid rgba(25, 255, 255, 0.3); /* garis tipis elegan */
        }
        .links a{
            box-shadow: 0px 10px 10px rgba(0,0,0.3);
        }
        .links a:hover {
        opacity: 0.9;
        transition: 0.3s;
        transform: translateY(-3px);
        background: linear-gradient(135deg, #6954d2 0%, #5642bc 100%);
        color: white;
        box-shadow: 0px 10px rgba(0,0,0,0.5);

}
        .performance-message {
           margin: 20px 0;
           padding: 15px;
           background: linear-gradient(135deg, #a999f6ff 0%, #9f90ebff 100%);
           border-radius: 10px;
           color: white;
           font-weight: bold;
           font-size: 1.2em;
           box-shadow: 0 4px 8px rgba(0,0,0,0.2);
       }
    </style>
    <style>
    .all-questions-results h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
        font-size: 1.5em;
    }
    .question-result {
        margin-bottom: 10px;
        border-radius: 8px;
        padding: 15px;
    }
    .question-info {
        font-size: 1.1em;
        margin-bottom: 5px;
    }
    .answer-info {
        font-size: 1em;
        font-weight: bold;
    }
    .question-correct {
        background: rgba(46, 204, 113, 0.2);
        border: 1px solid #2ecc71;
    }
    .question-incorrect {
        background: rgba(231, 76, 60, 0.2);
        border: 1px solid #e74c3c;
    }
    </style>
</head>
<body class="body">
    <div class="container">
        <h1>Permainan Selesai!</h1>
        <div class="level-indicator">Level <?php echo substr($game['level'], -1); ?> - <?php echo $game['level'] === 'level1' ? 'Jam Penuh' : ($game['level'] === 'level2' ? 'Setengah & Seperempat Jam' : 'Menit Lengkap'); ?></div>
        
        <div class="result">
            <p>Jawaban Benar: <?php echo $correctAnswers; ?> dari <?php echo $game['total_questions']; ?></p>
            <div class="score">Nilai: <?php echo round($finalScore, 2); ?>%</div>
            
            <!-- Tambahkan pesan interaktif berdasarkan kinerja -->
            <div class="performance-message">
                <?php
                // Tentukan pesan berdasarkan kinerja
                $message_performance = getPerformanceMessage($finalScore, $correctAnswers, $game['total_questions'], $game['level']);
                echo $message_performance;
                ?>
            </div>
        </div>
        
        <?php if (empty($_POST) || !empty($message)): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="name"><strong>Masukkan Nama Anda:</strong></label><br>
                    <input type="text" name="name" id="name" required>
                </div>
                <div class="form-group">
                    <button type="submit">Simpan Skor</button>
                </div>
            </form>
        <?php endif; ?>
        
        <!-- Tampilkan notifikasi skor berhasil disimpan setelah form -->
        <?php if (!empty($message)): ?>
            <?php if (strpos($message, 'berhasil disimpan') !== false): ?>
                <div class="success-message" style="margin: 20px 0; padding: 15px; background: linear-gradient(135deg, #56ab2f, #a8e063); border-radius: 10px; color: white; font-weight: bold; font-size: 1.2em; box-shadow: 0 4px 8px rgba(0,0,0.2); border: 2px solid #2ecc71; animation: fadeIn 0.5s ease-in;">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.5em; margin-right: 10px;">✓</span>
                        <span><?php echo $message; ?></span>
                    </div>
                </div>
                
                <script>
                    // Tambahkan efek animasi untuk notifikasi
                    document.addEventListener('DOMContentLoaded', function() {
                        const successMessage = document.querySelector('.success-message');
                        if (successMessage) {
                            // Tambahkan efek bounce saat muncul
                            successMessage.style.animation = 'bounceIn 0.8s ease';
                            
                            // Tambahkan efek perlahan menghilang setelah beberapa detik
                            setTimeout(function() {
                                successMessage.style.transition = 'opacity 2s ease';
                                successMessage.style.opacity = '0.7';
                            }, 3000);
                        }
                    });
                </script>
                
                <style>
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(-10px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    
                    @keyframes bounceIn {
                        0% { transform: scale(0.8); opacity: 0; }
                        50% { transform: scale(1.05); }
                        100% { transform: scale(1); opacity: 1; }
                    }
                </style>
            <?php else: ?>
                <!-- Tampilkan pesan error jika ada -->
                <div class="error-message" style="margin: 20px 0; padding: 15px; background: linear-gradient(135deg, #e74c3c, #c0392b); border-radius: 10px; color: white; font-weight: bold; font-size: 1.2em; box-shadow: 0 4px 8px rgba(0,0,0.2);">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.5em; margin-right: 10px;">✗</span>
                        <span><?php echo $message; ?></span>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="links">
            <a href="index.php">Menu Utama</a>
            <a href="learn.php">Belajar Lagi</a>
            <a href="leaderboard.php">Lihat Peringkat</a>
        </div>
        
        <!-- Tampilkan semua soal dan jawaban -->
        <div class="all-questions-results">
            <h2>Detail Jawaban Soal</h2>
            <div class="questions-list">
                <?php
                // Tampilkan semua soal dan jawaban
                $questions = $game['questions'];
                $questionScores = $game['question_scores'];
                $totalQuestionsAnswered = count($questionScores);
                $totalQuestionsExpected = $game['total_questions'];
                
                // Check if all questions were answered
                if ($totalQuestionsAnswered < $totalQuestionsExpected) {
                    echo '<div class="warning-message" style="background: #f39c12; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">';
                    echo 'Perhatian: Hanya ' . $totalQuestionsAnswered . ' dari ' . $totalQuestionsExpected . ' soal yang dijawab. ';
                    echo 'Permainan mungkin tidak selesai secara normal.';
                    echo '</div>';
                }
                
                for ($i = 0; $i < count($questions); $i++) {
                    $question = $questions[$i];
                    $score = isset($questionScores[$i]) ? $questionScores[$i] : 0;
                    $isCorrect = $score > 0;
                    
                    echo '<div class="question-result ' . ($isCorrect ? 'question-correct' : 'question-incorrect') . '">';
                    
                    echo '<div class="question-info">';
                    echo '<strong>Soal ' . ($i + 1) . ':</strong> ';
                    echo 'Jam analog menunjukkan <strong>' . $question['analog'] . '</strong>';
                    if ($i >= $totalQuestionsAnswered) {
                        echo ' <em>(Belum dijawab)</em>';
                    }
                    echo '</div>';
                    
                    echo '<div class="answer-info">';
                    if ($i < $totalQuestionsAnswered) {
                        echo 'Status: <strong>';
                        echo $isCorrect ? 'Benar' : 'Salah';
                        echo '</strong> ';
                        echo '(Skor: ' . $score . ')';
                    } else {
                        echo '<em>Soal ini belum dijawab</em>';
                    }
                    echo '</div>';
                    
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

         <!-- Audio Player Controls -->
         <div id="audio-controls" style="position: fixed; bottom: 20px; right: 20px; background: rgba(0,0,0,0.7); padding: 10px; border-radius: 10px; z-index: 1000; display: none;">
             <div style="display: flex; align-items: center; gap: 10px;">
                 <button id="play-pause-btn" style="background: #4CAF50; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;">⏸</button>
                 <label for="volume-control" style="color: white; font-size: 14px;">Volume:</label>
                 <input type="range" id="volume-control" min="0" max="1" step="0.1" value="0.5" style="width: 80px;">
             </div>
         </div>

         <audio id="backsound" loop style="display: none;">
             <source src="../assets/audio/Backsound.mp3" type="audio/mpeg">
             Browser Anda tidak mendukung elemen audio.
         </audio>

         <script>
         // Audio controls functionality with cross-page persistence and position sync
         document.addEventListener('DOMContentLoaded', function() {
             const audio = document.getElementById('backsound');
             const playPauseBtn = document.getElementById('play-pause-btn');
             const volumeControl = document.getElementById('volume-control');
             
             // Get audio state from sessionStorage or set defaults
             let audioState = JSON.parse(sessionStorage.getItem('audioState')) || {
                 isPlaying: false,
                 volume: 0.5,
                 currentTime: 0
             };
             
             // Set initial volume from state
             audio.volume = audioState.volume;
             volumeControl.value = audioState.volume;
             
             // Update button based on play state
             playPauseBtn.textContent = audioState.isPlaying ? '⏸' : '▶';
             
             // Set initial current time from state
             audio.currentTime = audioState.currentTime;
             
             // Try to play audio automatically (with user interaction fallback)
             function attemptAutoPlay() {
                 if (audioState.isPlaying) {
                     const playPromise = audio.play();
                     if (playPromise !== undefined) {
                         playPromise
                             .then(() => {
                                 // Autoplay started successfully
                                 audioState.isPlaying = true;
                                 audio.currentTime = audioState.currentTime;
                                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                 playPauseBtn.textContent = '⏸';
                             })
                             .catch(error => {
                                 // Autoplay failed, user will need to click play
                                 audioState.isPlaying = false;
                                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                 playPauseBtn.textContent = '▶';
                             });
                     }
                 }
             }
             
             // Attempt autoplay when page loads
             attemptAutoPlay();
             
             // Play/Pause functionality with better error handling
             playPauseBtn.addEventListener('click', function() {
                 if (audio.paused) {
                     const playPromise = audio.play();
                     if (playPromise !== undefined) {
                         playPromise
                             .then(() => {
                                 // Play started successfully
                                 audioState.isPlaying = true;
                                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                 playPauseBtn.textContent = '⏸';
                             })
                             .catch(error => {
                                 console.log('Play error:', error);
                                 // Retry with user interaction
                                 audio.play().then(() => {
                                     audioState.isPlaying = true;
                                     sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                     playPauseBtn.textContent = '⏸';
                                 }).catch(e => {
                                     console.log('Play failed again:', e);
                                 });
                             });
                     }
                 } else {
                     audio.pause();
                     audioState.isPlaying = false;
                     sessionStorage.setItem('audioState', JSON.stringify(audioState));
                     playPauseBtn.textContent = '▶';
                 }
             });
             
             // Volume control
             volumeControl.addEventListener('input', function() {
                 audio.volume = volumeControl.value;
                 audioState.volume = volumeControl.value;
                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
             });
             
             // Update audio state when audio ends naturally
             audio.addEventListener('ended', function() {
                 audioState.isPlaying = false;
                 audioState.currentTime = 0;
                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
                 playPauseBtn.textContent = '▶';
             });
             
             // Update audio state when audio is paused/stopped
             audio.addEventListener('pause', function() {
                 audioState.isPlaying = false;
                 audioState.currentTime = audio.currentTime;
                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
                 playPauseBtn.textContent = '▶';
             });
             
             // Update audio state when audio starts playing
             audio.addEventListener('play', function() {
                 audioState.isPlaying = true;
                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
                 playPauseBtn.textContent = '⏸';
             });
             
             // Periodically update current time to maintain sync
             setInterval(function() {
                 if (!audio.paused) {
                     audioState.currentTime = audio.currentTime;
                     sessionStorage.setItem('audioState', JSON.stringify(audioState));
                 }
             }, 10); // Update every 100ms for smoother sync
             
             // Handle page visibility changes to maintain audio state
             document.addEventListener('visibilitychange', function() {
                 if (document.visibilityState === 'visible') {
                     // Update button state when page becomes visible
                     playPauseBtn.textContent = audioState.isPlaying ? '⏸' : '▶';
                 }
             });
             
             // Handle beforeunload to maintain state
             window.addEventListener('beforeunload', function() {
                 audioState.isPlaying = !audio.paused;
                 audioState.currentTime = audio.currentTime;
                 sessionStorage.setItem('audioState', JSON.stringify(audioState));
             });
             
             // Hide audio controls on non-index pages
             document.getElementById('audio-controls').style.display = 'none';
             
             // Ensure button remains responsive
             playPauseBtn.addEventListener('touchstart', function(e) {
                 e.preventDefault(); // Prevent default touch behavior that might interfere
             });
             
             playPauseBtn.addEventListener('mousedown', function(e) {
                 e.preventDefault(); // Prevent default mouse behavior that might interfere
             });
             
             // Handle potential issues with button focus
             playPauseBtn.addEventListener('focus', function() {
                 this.blur(); // Remove focus to prevent visual artifacts
             });
         });
         </script>

        <!-- Tambahkan fungsi untuk menentukan pesan kinerja -->
    </body>
</html>

<?php
// Fungsi untuk menentukan pesan berdasarkan kinerja
function getPerformanceMessage($finalScore, $correctAnswers, $totalQuestions, $level) {
    // Hitung persentase akurasi
    $accuracy = ($correctAnswers / $totalQuestions) * 100;
    
    // Klasifikasikan kinerja berdasarkan skor dan akurasi
    if ($finalScore >= 90) {
        // Hasil sempurna atau hampir sempurna
        $messages = [
            "Luar biasa! Kamu benar-benar menguasai materi ini!",
            "Sempurna! Jawaban dan kecepatanmu luar biasa!",
            "Keren! Kamu menunjukkan keterampilan yang hebat!",
            "Hebat! Hasil yang fantastis!",
            "Kamu adalah master membaca jam!"
        ];
        
        // Pilih pesan secara acak
        return $messages[array_rand($messages)];
    } elseif ($finalScore >= 75) {
        // Hasil mendekati sempurna
        $messages = [
            "Bagus sekali! Kamu hampir mencapai kesempurnaan!",
            "Kerja bagus! Kamu menunjukkan pemahaman yang kuat!",
            "Hebat! Teruskan usahamu yang luar biasa!",
            "Sangat bagus! Kamu semakin dekat dengan kesempurnaan!",
            "Kemajuan yang luar biasa! Kamu pasti bisa lebih baik lagi!"
        ];
        
        return $messages[array_rand($messages)];
    } elseif ($finalScore >= 50) {
        // Hasil sedang
        $messages = [
            "Cukup bagus! Terus berlatih untuk hasil yang lebih baik!",
            "Kamu sudah memahami dasarnya, tingkatkan lagi!",
            "Bagus! Dengan lebih banyak latihan, kamu akan semakin hebat!",
            "Kamu sudah berada di jalur yang benar!",
            "Teruskan usahamu! Latihan membuat kesempurnaan!"
        ];
        
        return $messages[array_rand($messages)];
    } else {
        // Hasil rendah
        $messages = [
            "Jangan menyerah! Setiap kesalahan adalah peluang belajar!",
            "Teruskan berusaha! Kamu pasti bisa melakukannya!",
            "Belajar membutuhkan waktu. Terus berlatih!",
            "Kamu sudah memulai, dan itu langkah penting!",
            "Jangan putus asa! Setiap langkah membawamu lebih dekat ke tujuan!"
        ];
        
        return $messages[array_rand($messages)];
    }
}
?>
</html>
