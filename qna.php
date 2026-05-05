<?php
session_start();

use App\Classes\QnA;

require_once 'config.php';
require_once 'classes/Database.php';
require_once 'classes/QnA.php';

$pageKey   = 'qna';
$activePage = 'qna';
$extraCss   = ['css/accordion.css', 'css/banner.css'];
$extraJs    = ['js/accordion.js'];

// Inicializuj QnA triedu a nacitaj otazky
$qnaInstance = new QnA();
$questionsLoaded = $qnaInstance->loadQuestions();

// Ziskaj otazky
$questions = $qnaInstance->getQuestions();

// Fallback na staticke otazky ak databaza nie je dostupna
if (!$questionsLoaded || empty($questions)) {
    include "otazky.php";
}

include 'includes/header.php';
?>

  <main>
    <section class="banner">
      <div class="container text-white">
        <h1>Q&A</h1>
      </div>
    </section>
    <section class="container">
      <div class="row">
        <div class="col-100 text-center">
          <p><strong><em>Elit culpa id mollit irure sit. Ex ut et ea esse culpa officia ea incididunt elit velit veniam qui. Mollit deserunt culpa incididunt laborum commodo in culpa.</em></strong></p>
        </div>
      </div>
    </section>
      <section class="container">
        <?php 
          if ($questionsLoaded && is_array($questions)) {
              // Prepad z databazy
              foreach ($questions as $item) {
                  echo '<div class="accordion">';
                  echo '<div class="question">' . htmlspecialchars($item['question'], ENT_QUOTES, 'UTF-8') . '</div>';
                  echo '<div class="answer">' . htmlspecialchars($item['answer'], ENT_QUOTES, 'UTF-8') . '</div>';
                  echo '</div>';
              }
          } else if (isset($otazky) && is_array($otazky)) {
              // Fallback na staticke otazky z otazky.php
              for ($i = 0; $i < count($otazky); $i++) {
                  echo '<div class="accordion">';
                  echo '<div class="question">' . htmlspecialchars($otazky[$i], ENT_QUOTES, 'UTF-8') . '</div>';
                  echo '<div class="answer">' . htmlspecialchars($odpovede[$i], ENT_QUOTES, 'UTF-8') . '</div>';
                  echo '</div>';
              }
          } else {
              echo '<p class="text-center">Žiadne otázky nie sú dostupné.</p>';
          }
        ?>
      </section>
  </main>

<?php include 'includes/footer.php'; ?>
