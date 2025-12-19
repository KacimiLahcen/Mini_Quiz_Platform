let questionCount = 1;

// ==================== NAVIGATION ====================
function showSection(sectionId) {
    document.querySelectorAll('.section-content').forEach(section => {
        section.classList.add('hidden');
    });
    document.getElementById(sectionId).classList.remove('hidden');
}

// ==================== QUIZ MANAGEMENT ====================
function addQuestion() {
    questionCount++;
    const container = document.getElementById('questionsContainer');
    container.insertAdjacentHTML('beforeend', `...`); // نفس HTML
}

function removeQuestion(button) {
    const questionBlock = button.closest('.question-block');
    questionBlock.remove();

    const questions = document.querySelectorAll('.question-block');
    questions.forEach((q, index) => {
        q.querySelector('h5').textContent = `Question ${index + 1}`;
    });

    questionCount = questions.length;
}
