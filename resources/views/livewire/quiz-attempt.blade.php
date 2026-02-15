<div>
    <div
        x-data="quizPlayer({ questions: @js($questions), quizId: {{ $quiz->id }}, quizStartTime: '{{ $quizStartTime }}', attemptId: {{ $attempt->id }}, quizCompleted: @js($quizCompleted) })"
        x-init="initQuiz()"
        class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-4 px-4">
        <!-- Slimmer Quiz Container -->
        <div class="w-full max-w-lg bg-white shadow-xl rounded-2xl overflow-hidden transition-all duration-300">
            <!-- Slimmer Waiting Screen -->
            <template x-if="waiting">
                <div class="text-center p-8 bg-gradient-to-br from-blue-50 to-indigo-100">
                    <div class="w-16 h-16 mx-auto mb-6 relative">
                        <div class="absolute inset-0 border-3 border-indigo-200 rounded-full"></div>
                        <div class="absolute inset-2 border-3 border-indigo-500 rounded-full animate-spin"
                             style="animation-duration: 2s"></div>
                        <div class="absolute inset-0 flex items-center justify-center"><span
                                class="text-xl font-bold text-indigo-600" x-text="waitTimeLeft"></span></div>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Quiz Starting Soon!</h2>
                    <p class="text-gray-600 mb-1">Get ready to test your knowledge</p>
                    <p class="text-gray-500 text-sm">The quiz will begin automatically</p></div>
            </template> <!-- Slimmer Quiz Area -->
            <template x-if="!waiting && currentQuestion && !quizFinished">
                <div class="p-6"> <!-- Compact Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="bg-indigo-100 text-indigo-600 px-3 py-1.5 rounded-full text-sm font-semibold"> Q<span
                                    x-text="currentIndex + 1"></span>/<span x-text="totalQuestions"></span></div>
                            <div class="bg-green-100 text-green-600 px-2 py-1.5 rounded-full text-sm font-semibold"> 🏆
                                <span x-text="score"></span></div>
                        </div>
                        <div class="flex items-center space-x-2 bg-red-50 px-3 py-2 rounded-full text-sm"
                             :class="{ 'bg-green-100 text-green-600': timeLeft > 10, 'bg-yellow-100 text-yellow-600': timeLeft <= 10 && timeLeft > 5, 'bg-red-100 text-red-600': timeLeft <= 5 }">
                            <div class="w-2 h-2 rounded-full animate-pulse"
                                 :class="{ 'bg-green-500': timeLeft > 10, 'bg-yellow-500': timeLeft <= 10 && timeLeft > 5, 'bg-red-500': timeLeft <= 5 }"></div>
                            <span class="font-bold" x-text="timeLeft"></span> <span class="font-medium text-xs">s</span>
                        </div>
                    </div> <!-- Slimmer Progress Bar -->
                    <div class="w-full bg-gray-200 rounded-full h-2 mb-6">
                        <div
                            class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2 rounded-full transition-all duration-500 ease-out"
                            :style="width: ${((currentIndex + 1) / totalQuestions) * 100}%"></div>
                    </div> <!-- Compact Question --> <h3
                        class="text-xl font-semibold text-gray-800 mb-6 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100"
                        x-text="currentQuestion.question_text"></h3> <!-- Compact Options Grid -->
                    <div class="grid gap-3 mb-6">
                        <template x-for="(option, index) in currentQuestion.options" :key="option.id">
                            <button
                                class="w-full text-left p-4 rounded-xl border-2 transition-all duration-200 hover:shadow-md"
                                :class="{ 'border-indigo-500 bg-indigo-50 shadow-sm ring-1 ring-indigo-200': selectedOption === option.id, 'border-gray-200 hover:border-indigo-300 hover:bg-indigo-25': selectedOption !== option.id && !submitted, 'border-gray-100 bg-gray-50 opacity-60': submitted && selectedOption !== option.id }"
                                :disabled="submitted || questionAlreadySubmitted" @click="selectOption(option.id)">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 rounded-lg border-2 flex items-center justify-center font-bold text-sm"
                                        :class="selectedOption === option.id ? 'border-indigo-500 bg-indigo-500 text-white' : 'border-gray-300 text-gray-600 bg-white'">
                                        <span x-text="String.fromCharCode(65 + index)"></span></div>
                                    <span class="text-gray-700 text-base font-medium"
                                          x-text="option.option_text"></span></div>
                            </button>
                        </template>
                    </div> <!-- Compact Submit Button -->
                    <button
                        class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-4 rounded-xl font-bold text-base shadow-lg hover:shadow-xl transition-all duration-200 disabled:opacity-50 disabled:hover:shadow-lg"
                        :disabled="!selectedOption || submitted || questionAlreadySubmitted" @click="submitAnswer"><span
                            x-text="questionAlreadySubmitted ? 'Already Submitted' : (submitted ? 'Checking Answer...' : 'Submit Answer')"></span>
                    </button> <!-- Compact Feedback -->
                    <template x-if="showFeedback">
                        <div class="mt-6 p-4 rounded-xl border-2 shadow-md"
                             :class="isCorrect ? 'border-green-500 bg-green-50 text-green-800' : 'border-red-500 bg-red-50 text-red-800'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold shadow-md"
                                        :class="isCorrect ? 'bg-green-500 shadow-green-200' : 'bg-red-500 shadow-red-200'">
                                        <span x-text="isCorrect ? '✓' : '✗'"></span></div>
                                    <div><p class="font-bold text-lg mb-1" x-text="feedbackMessage"></p>
                                        <p class="text-xs opacity-80 font-medium"
                                           x-text="isCorrect ? 'Excellent work! 🎯' : 'Keep going! 💪'"></p></div>
                                </div>
                                <div class="bg-white px-3 py-1 rounded-full font-bold text-sm shadow-inner"
                                     :class="isCorrect ? 'text-green-600' : 'text-red-600'"
                                     x-text="feedbackTimer + 's'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </template> <!-- Slimmer Quiz Finished -->
            <template x-if="quizFinished">
                <div class="text-center p-8 bg-gradient-to-br from-green-50 via-blue-50 to-purple-50">
                    <div
                        class="w-24 h-24 mx-auto mb-6 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center text-white text-4xl shadow-lg">
                        🎉
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-3">Quiz Completed!</h2>
                    <p class="text-gray-600 mb-6">Congratulations on finishing the quiz</p>
                    <div class="bg-white rounded-2xl p-6 shadow-lg max-w-md mx-auto mb-6 border border-gray-100">
                        <div
                            class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-2"
                            x-text="score"></div>
                        <div class="text-gray-600 text-sm mb-3"> out of <span class="font-semibold"
                                                                              x-text="totalQuestions * 1000"></span>
                            points
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                            <div
                                class="bg-gradient-to-r from-green-400 to-blue-500 h-3 rounded-full transition-all duration-1000 ease-out"
                                :style="width: ${Math.max(5, (score / (totalQuestions * 1000)) * 100)}%"></div>
                        </div>
                        <div class="text-xs text-gray-500 font-medium"><span
                                x-text="Math.round((score / (totalQuestions * 1000)) * 100)"></span>% Success Rate
                        </div>
                    </div> <!-- Redirect Countdown -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 max-w-md mx-auto mb-6"><p
                            class="text-blue-700 font-medium text-sm"> Redirecting to home in <span
                                class="font-bold text-blue-800" x-text="redirectCountdown"></span> seconds... </p></div>
                    <!-- Removed Try Again button, only keep Back to Quizzes -->
                    <div class="flex justify-center">
                        <button onclick="window.location.href='/quizzes'"
                                class="bg-gray-500 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-gray-600 transition-colors duration-200 text-sm">
                            Back to Quizzes
                        </button>
                    </div>
                </div>
            </template>
        </div>
        <script>
            function quizPlayer({ questions, quizId, quizStartTime, attemptId, quizCompleted }) {
                return {
                    quizId,
                    questions,
                    quizStartTime,
                    attemptId,
                    quizCompleted,
                    currentIndex: 0,
                    currentQuestion: null,
                    selectedOption: null,
                    submitted: false,
                    showFeedback: false,
                    isCorrect: false,
                    feedbackMessage: '',
                    timeLeft: 15,
                    timer: null,
                    totalQuestions: questions.length,
                    score: 0,
                    quizFinished: false,
                    feedbackTimer: 5,
                    answerSubmittedAt: null,
                    questionAlreadySubmitted: false,
                    redirectCountdown: 10,
                    redirectTimer: null,
                    waiting: true,
                    waitTimeLeft: 0,
                    waitTimer: null,
                    storageKey: 'quizProgress_' + quizId + '_' + attemptId,
                    submittedQuestionsKey: 'submittedQuestions_' + quizId + '_' + attemptId,
                    quizCompletedKey: 'quizCompleted_' + quizId + '_' + attemptId,
                    feedbackKey: 'quiz_feedback_' + quizId + '_' + attemptId,

                    initQuiz() {
                        console.log('Initializing quiz...');

                        const localStorageCompleted = localStorage.getItem(this.quizCompletedKey) === 'true';
                        if (this.quizCompleted || localStorageCompleted) {
                            this.quizFinished = true;
                            this.startRedirectCountdown();
                            return;
                        }

                        this.loadProgress();

                        try {
                            const start = new Date(this.quizStartTime).getTime();
                            const now = new Date().getTime();
                            const diffSeconds = Math.max(0, Math.floor((start - now) / 1000));

                            this.waitTimeLeft = diffSeconds;

                            if (this.waitTimeLeft > 0) {
                                this.startWaitTimer();
                            } else {
                                this.waiting = false;
                                this.loadQuestion();
                            }
                        } catch (error) {
                            console.error('Error initializing quiz:', error);
                            this.waiting = false;
                            this.loadQuestion();
                        }
                    },

                    startRedirectCountdown() {
                        this.redirectCountdown = 10;
                        this.redirectTimer = setInterval(() => {
                            this.redirectCountdown--;
                            if (this.redirectCountdown <= 0) {
                                clearInterval(this.redirectTimer);
                                window.location.href = '/';
                            }
                        }, 1000);
                    },

                    loadProgress() {
                        try {
                            const saved = localStorage.getItem(this.storageKey);
                            if (saved) {
                                const progress = JSON.parse(saved);
                                this.currentIndex = progress.currentIndex || 0;
                                this.score = progress.score || 0;
                                this.quizFinished = progress.quizFinished || false;

                                if (this.quizFinished) {
                                    this.markQuizAsCompleted();
                                    this.startRedirectCountdown();
                                    return;
                                }

                                this.checkIfQuestionSubmitted();
                            }
                        } catch (error) {
                            console.warn('Failed to load progress:', error);
                            this.clearProgress();
                        }
                    },

                    markQuizAsCompleted() {
                        try {
                            localStorage.setItem(this.quizCompletedKey, 'true');
                        } catch (error) {
                            console.warn('Failed to mark quiz as completed:', error);
                        }
                    },

                    checkIfQuestionSubmitted() {
                        try {
                            const submitted = localStorage.getItem(this.submittedQuestionsKey);
                            if (submitted) {
                                const submittedQuestions = JSON.parse(submitted);
                                const currentQId = this.questions[this.currentIndex]?.id;
                                if (currentQId && submittedQuestions.includes(currentQId)) {
                                    this.questionAlreadySubmitted = true;
                                    this.submitted = true;
                                    const progress = JSON.parse(localStorage.getItem(this.storageKey) || '{}');
                                    this.selectedOption = progress.currentSelectedOption;
                                    this.answerSubmittedAt = progress.currentAnswerSubmittedAt;
                                }
                            }
                        } catch (error) {
                            console.warn('Failed to check submitted questions:', error);
                        }
                    },

                    markQuestionAsSubmitted() {
                        try {
                            const submitted = localStorage.getItem(this.submittedQuestionsKey);
                            const submittedQuestions = submitted ? JSON.parse(submitted) : [];
                            const currentQId = this.questions[this.currentIndex]?.id;

                            if (currentQId && !submittedQuestions.includes(currentQId)) {
                                submittedQuestions.push(currentQId);
                                localStorage.setItem(this.submittedQuestionsKey, JSON.stringify(submittedQuestions));
                            }
                        } catch (error) {
                            console.warn('Failed to mark question as submitted:', error);
                        }
                    },

                    saveProgress() {
                        try {
                            const progress = {
                                currentIndex: this.currentIndex,
                                score: this.score,
                                quizFinished: this.quizFinished,
                                currentSelectedOption: this.selectedOption,
                                currentAnswerSubmittedAt: this.answerSubmittedAt
                            };
                            localStorage.setItem(this.storageKey, JSON.stringify(progress));
                        } catch (error) {
                            console.warn('Failed to save progress:', error);
                        }
                    },

                    clearProgress() {
                        try {
                            localStorage.removeItem(this.storageKey);
                            localStorage.removeItem(this.submittedQuestionsKey);
                        } catch (error) {
                            console.warn('Failed to clear progress:', error);
                        }
                    },

                    startWaitTimer() {
                        this.waitTimer = setInterval(() => {
                            this.waitTimeLeft--;
                            if (this.waitTimeLeft <= 0) {
                                clearInterval(this.waitTimer);
                                this.waiting = false;
                                this.loadQuestion();
                            }
                        }, 1000);
                    },

                    loadQuestion() {
                        if (this.currentIndex >= this.totalQuestions) {
                            this.finishQuiz();
                            return;
                        }

                        this.currentQuestion = this.questions[this.currentIndex];
                        this.resetState();
                        this.checkIfQuestionSubmitted();

                        // 🔁 RESTORE FEEDBACK STATE IF EXISTS
                        const feedback = localStorage.getItem(this.feedbackKey);
                        if (feedback) {
                            const data = JSON.parse(feedback);

                            if (data.questionIndex === this.currentIndex) {
                                this.showFeedback = true;

                                const elapsed = Math.floor((Date.now() - data.startedAt) / 1000);
                                this.feedbackTimer = Math.max(0, data.feedbackTimer - elapsed);

                                if (this.feedbackTimer > 0) {
                                    this.startFeedbackTimer();
                                    return; // ⛔ DO NOT restart 15s timer
                                } else {
                                    localStorage.removeItem(this.feedbackKey);
                                    this.moveToNextQuestion();
                                    return;
                                }
                            }
                        }

                        // ▶️ ONLY start question timer if NOT in feedback
                        this.startTimer();
                        this.saveProgress();
                    },

                    resetTimer() {
                        this.timeLeft = 15;
                        localStorage.setItem(
                            `quiz_timer_${this.quizId}_${this.currentIndex}`,
                            15
                        );
                    },

                    resetState() {
                        if (!this.questionAlreadySubmitted) {
                            this.selectedOption = null;
                            this.submitted = false;
                        }
                        this.showFeedback = false;
                        this.isCorrect = false;
                        this.feedbackMessage = '';
                        this.timeLeft = 15;
                        this.answerSubmittedAt = null;
                        this.feedbackTimer = 5;
                    },

                    startTimer() {
                        clearInterval(this.timer);

                        const key = `quiz_timer_${this.quizId}_${this.currentIndex}`;

                        // 🔁 Restore time from localStorage if exists
                        const savedTime = localStorage.getItem(key);
                        this.timeLeft = savedTime !== null ? Number(savedTime) : 15;

                        this.timer = setInterval(() => {
                            this.timeLeft--;

                            // 💾 Save remaining time every second
                            localStorage.setItem(key, this.timeLeft);

                            if (this.timeLeft <= 0) {
                                clearInterval(this.timer);
                                localStorage.removeItem(key); // cleanup
                                this.showAnswer();
                            }
                        }, 1000);
                    },


                    selectOption(optionId) {
                        if (!this.submitted && !this.questionAlreadySubmitted) {
                            this.selectedOption = optionId;
                        }
                    },

                    submitAnswer() {
                        if (!this.selectedOption || this.submitted || this.questionAlreadySubmitted) return;
                        this.submitted = true;
                        this.answerSubmittedAt = this.timeLeft;
                        this.markQuestionAsSubmitted();
                        this.saveProgress();
                    },

                    showAnswer() {
                        const correct = this.currentQuestion.options.find(o => o.is_correct);
                        if (!correct) return;

                        if (this.submitted || this.questionAlreadySubmitted) {
                            this.isCorrect = this.selectedOption === correct.id;
                            if (this.isCorrect) {
                                const points = Math.round(1000 * ((this.answerSubmittedAt ?? 0) / 15));
                                this.score += points;
                                this.feedbackMessage = `Correct! +${points} points`;
                            } else {
                                this.feedbackMessage = `Incorrect! Correct answer: ${correct.option_text}`;
                            }
                        } else {
                            this.isCorrect = false;
                            this.feedbackMessage = `Time's up! Correct answer: ${correct.option_text}`;
                        }

                        this.showFeedback = true;

                        // ✅ SAVE FEEDBACK STATE
                        localStorage.setItem(this.feedbackKey, JSON.stringify({
                            feedbackTimer: this.feedbackTimer,
                            startedAt: Date.now(),
                            questionIndex: this.currentIndex
                        }));

                        this.saveProgress();

                        this.startFeedbackTimer();
                    },

                    startFeedbackTimer() {
                        const feedbackInterval = setInterval(() => {
                            this.feedbackTimer--;

                            // update storage
                            localStorage.setItem(this.feedbackKey, JSON.stringify({
                                feedbackTimer: this.feedbackTimer,
                                startedAt: Date.now(),
                                questionIndex: this.currentIndex
                            }));

                            if (this.feedbackTimer <= 0) {
                                clearInterval(feedbackInterval);
                                localStorage.removeItem(this.feedbackKey);
                                this.moveToNextQuestion();
                            }
                        }, 1000);
                    },

                    moveToNextQuestion() {
                        this.questionAlreadySubmitted = false;
                        this.currentIndex++;
                        this.saveProgress();
                        this.loadQuestion();
                    },
                    nextQuestion() {
                        clearInterval(this.timer);

                        // remove old timer
                        localStorage.removeItem(
                            `quiz_timer_${this.quizId}_${this.currentIndex}`
                        );

                        this.currentIndex++;
                        this.resetTimer();
                        this.startTimer();
                    },


                    finishQuiz() {
                        this.quizFinished = true;
                        this.markQuizAsCompleted();
                        this.clearProgress();
                        this.startRedirectCountdown();
                        if (typeof Livewire !== 'undefined') {
                            Livewire.dispatch('quizCompleted', { score: this.score });
                        }
                    },

                    destroy() {
                        clearInterval(this.timer);
                        clearInterval(this.waitTimer);
                        clearInterval(this.redirectTimer);
                    }
                };
            }

        </script>
    </div>
</div>
