let currentQuiz = null;

// ==================== STUDENT NAV ====================
function showStudentSection(sectionId, categoryName = '') {
    document.querySelectorAll('.student-section').forEach(section => {
        section.classList.add('hidden');
    });
    document.getElementById(sectionId).classList.remove('hidden');

    if (categoryName && sectionId === 'categoryQuizzes') {
        document.getElementById('categoryTitle').textContent = categoryName;
        loadQuizzesForCategory(categoryName);
    }

    if (sectionId === 'studentResults') {
        updateResultsTable();
    }
}

// ==================== QUIZ LIST ====================
function loadQuizzesForCategory(categoryName) {
    const quizContainer = document.getElementById('quizListContainer');
    quizContainer.innerHTML = `...`; // نفس map الذي أرسلته
}
