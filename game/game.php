<?php
session_start();
require_once '../config/config.php';
require_once '../includes/helpers.php';
require_once '../config/questions.php'; // Include the questions data

// Ambil level dari parameter URL
$level = isset($_GET['level']) ? $_GET['level'] : 'level1';

// Validasi level
$valid_levels = ['level1', 'level2', 'level3'];
if (!in_array($level, $valid_levels)) {
    $level = 'level1';
}

// Inisialisasi game session jika belum ada
if (!isset($_SESSION['game'])) {
    $_SESSION['game'] = [
        'level' => $level,
        'current_question' => 0,
        'total_questions' => TOTAL_QUESTIONS, // Ambil soal sesuai konfigurasi
        'score' => 0,
        'questions' => [],
        'start_time' => time(),
        'question_start_time' => time(),
        'time_per_question' => get_time_per_level($level),
        'question_scores' => []
    ];
    
    // Ambil soal untuk level ini dari bank soal
    if (isset($questions[$level])) {
        $level_questions = $questions[$level];
        shuffle($level_questions);
        $_SESSION['game']['questions'] = array_slice($level_questions, 0, TOTAL_QUESTIONS);
    }
} else {
    // Jika level berubah, reset game
    if ($_SESSION['game']['level'] !== $level) {
        $_SESSION['game'] = [
            'level' => $level,
            'current_question' => 0,
            'total_questions' => TOTAL_QUESTIONS,
            'score' => 0,
            'questions' => [],
            'start_time' => time(),
            'question_start_time' => time(),
            'time_per_question' => get_time_per_level($level),
            'question_scores' => []
        ];
        
        // Ambil soal untuk level ini dari bank soal
        if (isset($questions[$level])) {
            $level_questions = $questions[$level];
            shuffle($level_questions);
            $_SESSION['game']['questions'] = array_slice($level_questions, 0, TOTAL_QUESTIONS);
        }
    }
}

// Ambil data game dari session
$game = $_SESSION['game'];

// Jika parameter question ada di URL, atur nomor soal
if (isset($_GET['question'])) {
    $requested_question = (int)$_GET['question'];
    // Pastikan current_question tidak melebihi total_questions
    if ($requested_question >= 0 && $requested_question < $game['total_questions']) {
        $_SESSION['game']['current_question'] = $requested_question;
    }
    
    // Jika sudah selesai semua soal, arahkan ke result.php
    if ($_SESSION['game']['current_question'] >= $game['total_questions']) {
        header('Location: result.php');
        exit;
    }
}

// Jika permainan selesai, arahkan ke result.php
$totalQuestionsAnswered = count($_SESSION['game']['question_scores']);
if ($game['current_question'] >= $game['total_questions'] && $totalQuestionsAnswered >= $game['total_questions']) {
    header('Location: result.php');
    exit;
}

// Set waktu mulai soal saat ini jika belum diset
// Gunakan question index spesifik untuk menghindari kebingungan antar soal
$questionIndex = $game['current_question'];
$questionStartTimeKey = 'question_' . $questionIndex . '_start_time';

if (!isset($_SESSION['game'][$questionStartTimeKey]) || (isset($_SESSION['answer_processed']) && $_SESSION['answer_processed'])) {
    $_SESSION['game'][$questionStartTimeKey] = time();
    $_SESSION['game']['question_start_time'] = $_SESSION['game'][$questionStartTimeKey]; // for compatibility
    $_SESSION['answer_processed'] = false;
}

// Proses jawaban jika ada
$showNotification = false;
$isCorrect = false;
$userAnswer = null;
$correctAnswer = null;
$timeTaken = 0;
$questionScore = 0;

if ($_POST && isset($_POST['answer'])) {
    // Ambil soal saat ini untuk digunakan dalam pemrosesan jawaban
    $currentQuestion = $game['questions'][$game['current_question']];

    // Acak urutan pilihan jawaban
    $shuffledOptions = $currentQuestion['options'];
    shuffle($shuffledOptions);
    $currentQuestion['options'] = $shuffledOptions;
    
    $userAnswer = $_POST['answer'];
    $correctAnswer = $currentQuestion['analog'];
    
    // Hitung waktu yang dihabiskan untuk menjawab soal
    $questionIndex = $game['current_question'];
    $questionStartTimeKey = 'question_' . $questionIndex . '_start_time';
    $timeTaken = time() - $_SESSION['game'][$questionStartTimeKey];
    
    if (validateAnswer($userAnswer, $correctAnswer)) {
        // Hitung skor berdasarkan waktu
        $questionScore = calculate_time_score($userAnswer, $correctAnswer, $timeTaken, $game['time_per_question']);
        
        // Tambahkan ke skor total dan array skor per soal
        $_SESSION['game']['score'] += $questionScore;
        $_SESSION['game']['question_scores'][] = $questionScore;
        
        $showNotification = true;
        $isCorrect = true;
    } else {
        // Jika jawaban salah, tetap tambahkan ke array skor per soal dengan nilai 0
        $_SESSION['game']['question_scores'][] = 0;
        $showNotification = true;
        $isCorrect = false;
    }
    
    // Tambahkan flag untuk menunjukkan bahwa jawaban telah diproses
    $_SESSION['answer_processed'] = true;
    
    // Setel nomor soal berikutnya
    if ($_SESSION['game']['current_question'] < $game['total_questions'] - 1) {
        $_SESSION['game']['current_question']++;
    } else {
        // Ini adalah soal terakhir, setelah jawaban diproses, arahkan ke result.php
        $_SESSION['game']['current_question']++;
        header('Location: result.php');
        exit;
    }
} else if (isset($_POST['timeout'])) {
    // Jika terjadi timeout, tangani seperti jawaban salah
    $currentQuestion = $game['questions'][$game['current_question']];
    
    // Acak urutan pilihan jawaban
    $shuffledOptions = $currentQuestion['options'];
    shuffle($shuffledOptions);
    $currentQuestion['options'] = $shuffledOptions;
    
    $userAnswer = null;
    $correctAnswer = $currentQuestion['analog'];
    $questionIndex = $game['current_question'];
    $questionStartTimeKey = 'question_' . $questionIndex . '_start_time';
    $timeTaken = time() - $_SESSION['game'][$questionStartTimeKey]; // Waktu yang dihabiskan sebelum timeout
    
    // Tambahkan skor 0 untuk timeout
    $_SESSION['game']['question_scores'][] = 0;
    
    $showNotification = true;
    $isCorrect = false;
    
    // Tambahkan flag untuk menunjukkan bahwa jawaban telah diproses
    $_SESSION['answer_processed'] = true;
    
    // Setel nomor soal berikutnya
    if ($_SESSION['game']['current_question'] < $game['total_questions'] - 1) {
        $_SESSION['game']['current_question']++;
    } else {
        // Ini adalah soal terakhir, setelah timeout diproses, arahkan ke result.php
        $_SESSION['game']['current_question']++;
        header('Location: result.php');
        exit;
    }
} else if (!isset($_SESSION['answer_processed'])) {
    // Jika tidak ada jawaban yang diproses, reset flag
    $_SESSION['answer_processed'] = false;
}

// Cek apakah game selesai (jumlah soal tercapai)
if ($_SESSION['game']['current_question'] >= $game['total_questions']) {
    // Pastikan semua soal telah diproses sebelum redirect ke result.php
    $totalQuestionsAnswered = count($_SESSION['game']['question_scores']);
    if ($totalQuestionsAnswered >= $game['total_questions']) {
        header('Location: result.php');
        exit;
    } else {
        // Jika soal belum semua diproses tapi counter sudah mencapai batas,
        // kembalikan counter ke jumlah soal yang sebenarnya sudah dijawab
        // Tapi pastikan tidak melebihi total jumlah soal
        $_SESSION['game']['current_question'] = min($totalQuestionsAnswered, $game['total_questions'] - 1);
    }
}

// Tambahkan pengecekan tambahan: jika jumlah jawaban yang diproses sudah sama dengan total soal,
// maka arahkan ke result.php sebelum menampilkan halaman
if (count($_SESSION['game']['question_scores']) >= $game['total_questions']) {
    header('Location: result.php');
    exit;
}

// Update variabel $game setelah pemrosesan jawaban untuk memastikan progress terbaru
$game = $_SESSION['game'];

// Ambil soal saat ini berdasarkan current_question yang diperbarui
// Pastikan index tidak melebihi jumlah soal yang tersedia
$questionIndex = min($game['current_question'], count($game['questions']) - 1);
$currentQuestion = $game['questions'][$questionIndex];

// Acak urutan pilihan jawaban
$shuffledOptions = $currentQuestion['options'];
shuffle($shuffledOptions);
$currentQuestion['options'] = $shuffledOptions;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Level <?php echo substr($game['level'], -1); ?> - <?php echo APP_NAME; ?></title>
    <style>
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
            border: 1px solid rgba(255, 255, 255, 0.3); /* garis tipis elegan */
        }
    </style>
</head>

<body class="body">
    <div class="container">
        <div class="level-indicator" style="font-size:20px">Level <?php echo substr($game['level'], -1); ?> -
            <?php echo $game['level'] === 'level1' ? 'Jam Penuh' : ($game['level'] === 'level2' ? 'Setengah & Seperempat Jam' : 'Menit Lengkap'); ?>
        </div>



        <div class="question-container">
            <div class="progress">
                Soal <?php echo ($questionIndex + 1); ?> dari <?php echo $game['total_questions']; ?>
            </div>
            <p class="question">Jam berapa yang ditunjukkan oleh jam analog di bawah ini?</p>

            <div class="clock-display">
                <div class="clock-face">
                    <!-- Hour markers -->
                    <?php for ($h = 1; $h <= 12; $h++): ?>
                    <?php
                        $time_parts = explode(':', $currentQuestion['analog']);
                        $hour = (int)$time_parts[0];
                        $minute = (int)$time_parts[1];
                        $angle = ($h * 30) * (M_PI / 180) - M_PI/2; // 30 degrees per hour, offset by -90 degrees
                        ?>
                    <?php $x = 50 + 40 * cos($angle); ?>
                    <?php $y = 50 + 40 * sin($angle); ?>
                    <div class="clock-number clock-hour-number"
                        style="left: <?php echo $x; ?>%; top: <?php echo $y; ?>%;">
                        <?php echo $h; ?>
                    </div>
                    <?php endfor; ?>

                    <!-- Minute ticks (including second markers) -->
                    <?php for ($m = 0; $m < 60; $m++): ?>
                    <?php if ($m % 5 != 0): // Skip positions where hour markers are ?>
                    <?php $angle = ($m * 6) * (M_PI / 180) - M_PI/2; // 6 degrees per minute, offset by -90 degrees ?>
                    <?php $x1 = 50 + 45 * cos($angle); ?>
                    <?php $y1 = 50 + 45 * sin($angle); ?>
                    <?php $x2 = 50 + 42 * cos($angle); // Inner point of the tick ?>
                    <?php $y2 = 50 + 42 * sin($angle); ?>
                    <div class="clock-tick" style="
                                left: <?php echo $x1; ?>%;
                                top: <?php echo $y1; ?>%;
                                transform: rotate(<?php echo $m * 6; ?>deg) translate(-50%, -50%)
                            "></div>
                    <?php endif; ?>
                    <?php endfor; ?>

                    <div class="hand hour-hand" id="question-hour-hand"></div>
                    <div class="hand minute-hand" id="question-minute-hand"></div>
                    <div class="center-dot"></div>
                </div>
            </div>

            <script>
            // Set the clock to show the correct time
            document.addEventListener('DOMContentLoaded', function() {
                const timeParts = "<?php echo $currentQuestion['analog']; ?>".split(':');
                const hour = parseInt(timeParts[0]);
                const minute = parseInt(timeParts[1]);

                // Calculate degrees for each hand
                const minutesDegrees = ((minute / 60) * 360) + 90;
                const hoursDegrees = ((hour % 12) / 12) * 360 + ((minute / 60) * 30) + 90;

                // Apply rotation to hands
                const hourHand = document.getElementById('question-hour-hand');
                const minuteHand = document.getElementById('question-minute-hand');

                if (hourHand) {
                    hourHand.style.transform = `rotate(${hoursDegrees}deg)`;
                }

                if (minuteHand) {
                    minuteHand.style.transform = `rotate(${minutesDegrees}deg)`;
                }
            });
            </script>
            <?php if ($showNotification): ?>
            <?php if ($isCorrect): ?>
            <div class="notification correct-notification">
                Jawaban benar! Skor Anda bertambah.
            </div>
            <?php else: ?>
            <div class="notification incorrect-notification">
                Jawaban salah! Jawaban yang benar adalah <?php echo $correctAnswer; ?>.
            </div>
            <?php endif; ?>
            
            <?php if ($showNotification): // Only show redirect logic if answer was processed ?>
            <script>
            // Tunggu sebentar untuk memastikan notifikasi muncul sebelum redirect
            setTimeout(function() {
                // Redirect ke soal berikutnya
                window.location.href = 'game.php?level=<?php echo $game['level']; ?>';
            }, <?php echo $isCorrect ? 1500 : 2000; ?>);
            </script>
            
            <!-- Fallback form to ensure progression even if JavaScript fails -->
            <form id="nextQuestionForm" method="GET" style="display:none;">
                <input type="hidden" name="level" value="<?php echo $game['level']; ?>">
                <input type="submit" value="Lanjut ke Soal Berikutnya" id="nextBtn">
            </form>
            
            <script>
            // Fallback function in case the automatic redirect fails
            function goToNextQuestion() {
                document.getElementById('nextQuestionForm').submit();
            }
            
            // Add a manual button to advance to next question after a certain time
            setTimeout(function() {
                const manualNextBtn = document.createElement('button');
                manualNextBtn.type = 'button';
                manualNextBtn.textContent = 'Lanjut ke Soal Berikutnya';
                manualNextBtn.style.cssText = 'margin-top: 15px; padding: 10px 15px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer;';
                manualNextBtn.onclick = function() {
                    goToNextQuestion();
                };
                document.querySelector('.question-container').appendChild(manualNextBtn);
            }, 3000); // Show manual button after 3 seconds
            </script>
            <?php endif; ?>
            <?php endif; ?>
            <div>
                <form method="POST" id="answerForm">
                    <div class="options">
                        <?php foreach ($currentQuestion['options'] as $option): ?>
                        <button type="submit" name="answer" value="<?php echo $option; ?>" class="option-btn">
                            <?php echo $option; ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </form>
            </div>
            <div class="score">
                Skor sementara: <?php echo round($game['score']); ?>
            </div>
            
            <!-- Timer -->
            <div id="timer-container" class="timer">
                <div id="time-left" class="time-left">Sisa Waktu: <span id="time-count"><?php echo $game['time_per_question']; ?></span>s</div>
            </div>

            <a href="index.php" class="btn-back">Kembali ke Menu</a>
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

         <!-- Audio elements for correct and wrong answers -->
         <audio id="correct-sound" style="display: none;">
             <source src="../assets/audio/Correct.mp3" type="audio/mpeg">
         </audio>
         <audio id="wrong-sound" style="display: none;">
             <source src="../assets/audio/Wrong.mp3" type="audio/mpeg">
         </audio>

         <script>
         // Play sound based on answer correctness
         document.addEventListener('DOMContentLoaded', function() {
             // Check if there's a notification to show (meaning an answer was processed)
             const notificationDiv = document.querySelector('.notification');
             if (notificationDiv) {
                 if (notificationDiv.classList.contains('correct-notification')) {
                     // Play correct sound
                     const correctSound = document.getElementById('correct-sound');
                     correctSound.play().catch(e => console.log('Audio play error:', e));
                 } else if (notificationDiv.classList.contains('incorrect-notification')) {
                     // Play wrong sound
                     const wrongSound = document.getElementById('wrong-sound');
                     wrongSound.play().catch(e => console.log('Audio play error:', e));
                 }
             }
         });
         </script>

        <!-- Timer Script -->
        <script>
        // Timer functionality
        document.addEventListener('DOMContentLoaded', function() {
            const timeLeftElement = document.getElementById('time-count');
            const timePerQuestion = <?php echo $game['time_per_question']; ?>;
            
            // Get the initial time remaining based on when the question started
            const questionStartTime = <?php echo $_SESSION['game'][$questionStartTimeKey]; ?>;
            const currentTime = Math.floor(Date.now() / 1000);
            let timeLeft = timePerQuestion - (currentTime - questionStartTime);
            
            // Ensure timeLeft doesn't go negative
            if (timeLeft < 0) timeLeft = 0;
            
            // Update timer display
            function updateTimerDisplay() {
                timeLeftElement.textContent = timeLeft;
                
                // Change color when time is running low
                if (timeLeft <= 5) {
                    timeLeftElement.style.color = '#e74c3c';
                    timeLeftElement.style.fontWeight = 'bold';
                } else {
                    timeLeftElement.style.color = '';
                    timeLeftElement.style.fontWeight = '';
                }
            }
            
            // Initialize the display
            updateTimerDisplay();
            
            // Start the timer countdown
            const timerInterval = setInterval(function() {
                timeLeft--;
                updateTimerDisplay();
                
                // If time runs out, submit the form automatically with a dummy answer
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    
                    // Create a form submission with a special timeout value
                    const form = document.querySelector('form');
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'timeout';
                    hiddenInput.value = '1';
                    form.appendChild(hiddenInput);
                    form.submit();
                }
            }, 1000);  // Perbaikan: ubah dari 100ms ke 1000ms agar timer berjalan per detik
            
            // Handle timeout submission
            <?php if (isset($_POST['timeout'])): ?>
            // If timeout occurred, let PHP handle the question transition
            <?php endif; ?>
        });
        </script>

    </body>
</html>

<?php
// Fungsi untuk mendapatkan waktu per soal berdasarkan level
function get_time_per_level($level) {
    switch ($level) {
        case 'level1':
            return 30; // 30 detik untuk level 1
        case 'level2':
            return 25; // 25 detik untuk level 2
        case 'level3':
            return 20; // 20 detik untuk level 3
        default:
            return 30; // Default 30 detik
    }
}

// Fungsi untuk menghitung skor berdasarkan waktu
function calculate_time_score($userAnswer, $correctAnswer, $timeTaken, $timePerQuestion) {
    if (!validateAnswer($userAnswer, $correctAnswer)) {
        return 0; // Jawaban salah, skor 0
    }
    
    // Base score adalah 10
    $baseScore = 10;
    
    // Hitung faktor kecepatan berdasarkan waktu yang tersisa
    $timeRemaining = max(0, $timePerQuestion - $timeTaken);
    $speedFactor = 1 + ($timeRemaining / $timePerQuestion); // Faktor antara 1 (waktu habis) sampai 2 (waktu masih penuh)
    
    // Hitung skor akhir
    $finalScore = $baseScore * $speedFactor;
    
    // Kembalikan sebagai integer untuk menghindari desimal
    return round($finalScore);
}
?>

</html>