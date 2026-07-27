/**
 * Theme Forms AJAX Handler JS
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Consultation Form (Hero Section Form & general trials bookings)
    const consultationForm = document.getElementById('consultation-form-el');
    const consultationWrapper = document.getElementById('hero-form'); // Container that holds form / success state

    if (consultationForm && consultationWrapper) {
        consultationForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // Set loading state on submit button
            const submitBtn = consultationForm.querySelector('button[type="submit"]');
            const originalBtnContent = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin h-5 w-5 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Booking Your Session...
                `;
            }

            const formData = new FormData(consultationForm);
            const params = new URLSearchParams();
            for (const pair of formData) {
                params.append(pair[0], pair[1]);
            }
            params.append('action', 'book_consultation');
            params.append('nonce', evolution_fitness_ajax.nonce);

            fetch(evolution_fitness_ajax.ajax_url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: params
            })
                .then(response => response.json())
                .then(res => {
                    if (res.success) {
                        const leadName = res.data.name || 'Friend';
                        // Show Success State
                        consultationWrapper.innerHTML = `
                        <div class="flex flex-col items-center justify-center py-12 gap-4">
                            <div class="w-16 h-16 rounded-full bg-primary/10 border border-primary/30 flex items-center justify-center animate-pulse-glow">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-700 text-foreground">Booked! 🎉</h3>
                            <p class="text-[#888888] text-sm text-center max-w-xs">
                                Thanks, ${leadName}! Our certified trainer will call you within 2 hours to schedule your free consultation.
                            </p>
                            <a
                                href="https://wa.me/919876543210?text=Hi! I just booked a free consultation at Evolution Fitness Club. My name is ${encodeURIComponent(leadName)}."
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-primary px-6 py-3 rounded-xl text-sm font-700 flex items-center gap-2 mt-2"
                            >
                                Confirm on WhatsApp
                            </a>
                        </div>
                    `;
                    } else {
                        alert(res.data.message || 'An error occurred. Please try again.');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnContent;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error submitting consultation:', error);
                    alert('Submission failed. Please check your connection and try again.');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnContent;
                    }
                });
        });
    }

    // 2. AI Assessment Form
    const aiForm = document.getElementById('ai-assessment-form-el');
    const aiPlaceholder = document.getElementById('ai-results-placeholder');
    const aiResults = document.getElementById('ai-results-content');

    if (aiForm && aiPlaceholder && aiResults) {
        aiForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // Set loading state on button
            const submitBtn = aiForm.querySelector('button[type="submit"]');
            const originalBtnContent = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    Generating Your Plan...
                `;
            }

            const formData = new FormData(aiForm);
            const params = new URLSearchParams();
            for (const pair of formData) {
                params.append(pair[0], pair[1]);
            }
            params.append('action', 'ai_assessment');
            params.append('nonce', evolution_fitness_ajax.nonce);

            // Simulate the React setTimeout delay (1.8s) for a cooler UX and loading animation
            setTimeout(() => {
                fetch(evolution_fitness_ajax.ajax_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: params
                })
                    .then(response => response.json())
                    .then(res => {
                        if (res.success) {
                            const data = res.data;

                            // Hide placeholder, show results card
                            aiPlaceholder.classList.add('hidden');
                            aiResults.classList.remove('hidden');

                            // Fill in report content
                            document.getElementById('ai-report-username').textContent = `Personalized for ${data.name}`;
                            document.getElementById('ai-bmi-score').textContent = data.bmi;

                            // Set BMI Gauge meter
                            const gauge = document.getElementById('ai-bmi-gauge');
                            if (gauge) {
                                gauge.style.width = `${data.bmi_percent}%`;
                            }

                            // Category text & class colors
                            const categoryEl = document.getElementById('ai-bmi-category');
                            if (categoryEl) {
                                categoryEl.textContent = data.category;
                                // Reset class colors first
                                categoryEl.className = 'text-sm font-700 mt-2';
                                // Add specific category color
                                categoryEl.classList.add(data.category_color);
                            }

                            // Recommended Workout & suggested membership
                            document.getElementById('ai-workout-plan').textContent = data.workout_plan;
                            document.getElementById('ai-membership-plan').textContent = data.membership_plan;

                            // Weekly schedule items
                            const scheduleContainer = document.getElementById('ai-weekly-schedule-list');
                            if (scheduleContainer && data.schedule) {
                                scheduleContainer.innerHTML = '';

                                // Slice schedule to show max 4 items and trailing count if any
                                const showItems = data.schedule.slice(0, 4);
                                showItems.forEach(day => {
                                    const li = document.createElement('div');
                                    li.className = 'flex items-center gap-2 text-xs text-[#888888]';
                                    li.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-primary flex-shrink-0"></span> ${day}`;
                                    scheduleContainer.appendChild(li);
                                });

                                if (data.schedule.length > 4) {
                                    const remaining = data.schedule.length - 4;
                                    const moreLi = document.createElement('span');
                                    moreLi.className = 'text-xs text-primary font-600';
                                    moreLi.textContent = `+${remaining} more days...`;
                                    scheduleContainer.appendChild(moreLi);
                                }
                            }

                            // Scroll review panel smoothly into viewport
                            aiResults.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                        } else {
                            alert(res.data.message || 'An error occurred. Please try again.');
                        }

                        // Reset button state
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnContent;
                        }
                    })
                    .catch(error => {
                        console.error('Error calculating AI plan:', error);
                        alert('Calculation failed. Please check your connection.');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnContent;
                        }
                    });
            }, 1200); // 1.2s delay for realism
        });
    }
});
