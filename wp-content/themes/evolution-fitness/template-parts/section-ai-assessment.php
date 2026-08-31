<?php

/**
 * Template part for displaying the AI Assessment Section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<section id="ai-assessment" class="py-24 px-6 relative overflow-hidden">
    <!-- Background accent blob -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] blob-accent opacity-20 pointer-events-none translate-x-1/2 -translate-y-1/4"></div>

    <div class="max-w-[1200px] mx-auto relative z-10">

        <!-- Header -->
        <div class="text-center mb-14 reveal">
            <span class="section-label block mb-3"><?php esc_html_e('AI-Powered', 'evolution-fitness'); ?></span>
            <h2 class="text-section-title font-800 text-foreground leading-tight mb-4">
                <?php esc_html_e('Get Your Free', 'evolution-fitness'); ?> <span class="text-primary"><?php esc_html_e('Workout Plan', 'evolution-fitness'); ?></span>
            </h2>
            <p class="text-[#888888] text-base sm:text-lg sm:text-md max-w-xl mx-auto leading-relaxed">
                <?php esc_html_e('Tell us a little about yourself. Our AI reads your body metrics and fitness goal, then builds a personalized workout plan in seconds — no guesswork, no generic templates.', 'evolution-fitness'); ?>
            </p>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            <!-- Left Column: Metrics Input Form -->
            <div class="glass-card rounded-2xl p-8 border border-border reveal-left">
                <form id="ai-assessment-form-el" class="flex flex-col gap-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="ai-name" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Name', 'evolution-fitness'); ?></label>
                            <input type="text" id="ai-name" name="name" required placeholder="<?php esc_attr_e('Priya Shankar', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
                        </div>
                        <div>
                            <label for="ai-phone" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Phone', 'evolution-fitness'); ?></label>
                            <input type="tel" id="ai-phone" name="phone" required placeholder="<?php esc_attr_e('+91 95144 05144', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="ai-email" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Email', 'evolution-fitness'); ?></label>
                            <input type="email" id="ai-email" name="email" required placeholder="<?php esc_attr_e('priya@example.com', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
                        </div>
                        <div>
                            <label for="ai-age" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Age', 'evolution-fitness'); ?></label>
                            <input type="number" id="ai-age" name="age" required min="15" max="70" placeholder="<?php esc_attr_e('28', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="ai-gender" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Gender', 'evolution-fitness'); ?></label>
                            <select id="ai-gender" name="gender" required class="input-field w-full px-4 py-3 rounded-xl text-sm appearance-none">
                                <option value="" disabled selected><?php esc_html_e('Select', 'evolution-fitness'); ?></option>
                                <option value="male" class="text-black"><?php esc_html_e('Male', 'evolution-fitness'); ?></option>
                                <option value="female" class="text-black"><?php esc_html_e('Female', 'evolution-fitness'); ?></option>
                                <option value="other" class="text-black"><?php esc_html_e('Other', 'evolution-fitness'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="ai-height" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Height (cm)', 'evolution-fitness'); ?></label>
                            <input type="number" id="ai-height" name="height" required min="100" max="230" placeholder="<?php esc_attr_e('170', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
                        </div>
                        <div>
                            <label for="ai-weight" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Weight (kg)', 'evolution-fitness'); ?></label>
                            <input type="number" id="ai-weight" name="weight" required min="30" max="200" placeholder="<?php esc_attr_e('75', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
                        </div>
                    </div>
                    <div>
                        <label for="ai-goal" class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1.5"><?php esc_html_e('Fitness Goal', 'evolution-fitness'); ?></label>
                        <select id="ai-goal" name="goal" required class="input-field w-full px-4 py-3 rounded-xl text-sm appearance-none">
                            <option value="" disabled selected><?php esc_html_e('Select your primary goal', 'evolution-fitness'); ?></option>
                            <option value="weight-loss" class="text-black"><?php esc_html_e('Weight Loss', 'evolution-fitness'); ?></option>
                            <option value="muscle-gain" class="text-black"><?php esc_html_e('Muscle Gain', 'evolution-fitness'); ?></option>
                            <option value="strength" class="text-black"><?php esc_html_e('Strength Training', 'evolution-fitness'); ?></option>
                            <option value="yoga" class="text-black"><?php esc_html_e('Yoga & Flexibility', 'evolution-fitness'); ?></option>
                            <option value="zumba" class="text-black"><?php esc_html_e('Zumba & Dance Fitness', 'evolution-fitness'); ?></option>
                            <option value="general" class="text-black"><?php esc_html_e('General Fitness', 'evolution-fitness'); ?></option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full py-4 rounded-xl text-[15px] font-700 tracking-wide flex items-center justify-center gap-2 mt-2">
                        <span><?php esc_html_e('Generate My Plan', 'evolution-fitness'); ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Right Column: Interactive Results Cards Wrapper -->
            <div class="glass-card rounded-2xl p-8 border border-border reveal-right flex flex-col justify-center min-h-[460px]">

                <!-- Initial State: Placeholder -->
                <div id="ai-results-placeholder" class="flex flex-col items-center justify-center h-full gap-6 py-12">
                    <div class="w-20 h-20 rounded-full border-2 border-[#222222] flex items-center justify-center">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.5">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                        </svg>
                    </div>
                    <div class="text-center">
                        <h3 class="text-lg font-700 text-foreground mb-2"><?php esc_html_e('Your Plan Appears Here', 'evolution-fitness'); ?></h3>
                        <p class="text-sm text-[#888888] leading-relaxed max-w-xs">
                            <?php esc_html_e('Fill in your details and click Generate — your personalized workout plan will appear instantly.', 'evolution-fitness'); ?>
                        </p>
                    </div>
                    <div class="w-full grid grid-cols-2 gap-3 opacity-30 pointer-events-none">
                        <?php
                        $mocks = array(esc_html__('BMI Score', 'evolution-fitness'), esc_html__('Fitness Category', 'evolution-fitness'), esc_html__('Workout Plan', 'evolution-fitness'), esc_html__('Membership', 'evolution-fitness'));
                        foreach ($mocks as $mock) :
                        ?>
                            <div class="bg-muted rounded-xl p-4 h-16 flex items-center justify-center text-[11px] text-[#888888] uppercase font-600 tracking-wider">
                                <?php echo esc_html($mock); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Calculated State: Dynamic Report Card (Hidden by default) -->
                <div id="ai-results-content" class="hidden flex flex-col gap-6 w-full">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg sm:text-md font-700 text-foreground"><?php esc_html_e('Your AI Fitness Report', 'evolution-fitness'); ?></h3>
                            <p class="text-xs text-[#888888]" id="ai-report-username"><?php esc_html_e('Personalized report', 'evolution-fitness'); ?></p>
                        </div>
                    </div>

                    <!-- BMI Gauge meter -->
                    <!-- BMI Gauge meter -->
                    <div class="bg-muted rounded-xl p-5">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm font-600 text-[#888888]"><?php esc_html_e('BMI Score', 'evolution-fitness'); ?></span>
                            <span class="text-xs font-700 uppercase tracking-[0.2em] text-[#888888]"><?php esc_html_e('Body Mass Index', 'evolution-fitness'); ?></span>
                        </div>

                        <div class="relative mx-auto w-full max-w-[220px]">
                            <svg viewBox="0 0 200 115" class="w-full h-auto overflow-visible">
                                <!-- Zone arcs: Underweight / Healthy / Overweight / Obese -->
                                <path d="M20,100 A80,80 0 0 1 43.43,43.43" stroke="#38bdf8" stroke-width="14" fill="none" stroke-linecap="round" />
                                <path d="M43.43,43.43 A80,80 0 0 1 100,20" stroke="var(--primary)" stroke-width="14" fill="none" stroke-linecap="round" />
                                <path d="M100,20 A80,80 0 0 1 156.57,43.43" stroke="#f59e0b" stroke-width="14" fill="none" stroke-linecap="round" />
                                <path d="M156.57,43.43 A80,80 0 0 1 180,100" stroke="#ef4444" stroke-width="14" fill="none" stroke-linecap="round" />

                                <!-- Needle: rotated via JS around its pivot (100,100) -->
                                <g id="ai-bmi-needle" style="transform-origin: 100px 100px; transform: rotate(-90deg); transition: transform 1s cubic-bezier(0.34, 1.56, 0.64, 1);">
                                    <line x1="100" y1="100" x2="100" y2="32" stroke="#ffffff" stroke-width="3" stroke-linecap="round" />
                                    <circle cx="100" cy="100" r="7" fill="#ffffff" stroke="var(--primary)" stroke-width="2" />
                                </g>
                            </svg>

                            <div class="absolute inset-x-0 -bottom-10 flex flex-col items-center">
                                <span class="text-2xl font-800 text-primary" id="ai-bmi-score">0.0</span>
                                <span class="text-[9px] uppercase tracking-[0.2em] text-[#888888]" id="ai-bmi-label"><?php esc_html_e('Healthy', 'evolution-fitness'); ?></span>
                            </div>
                        </div>

                        <!-- <div class="mt-2 flex justify-between text-[10px] text-[#888888]">
                            <span><`?php esc_html_e('Underweight', 'evolution-fitness'); ?></span>
                            <span><`?php esc_html_e('Healthy', 'evolution-fitness'); ?></span>
                            <span><`?php esc_html_e('Overweight', 'evolution-fitness'); ?></span>
                            <span><`?php esc_html_e('Obese', 'evolution-fitness'); ?></span>
                        </div> -->
                        <p class="text-sm font-700 mt-3 text-primary text-center" id="ai-bmi-category"><?php esc_html_e('Healthy Weight', 'evolution-fitness'); ?></p>
                    </div>

                    <!-- Recommended Workout -->
                    <div class="bg-muted rounded-xl p-5">
                        <span class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-2"><?php esc_html_e('Recommended Workout', 'evolution-fitness'); ?></span>
                        <p class="text-sm font-600 text-foreground leading-relaxed" id="ai-workout-plan">Workout Plan Details</p>
                    </div>

                    <!-- Weekly Schedule list -->
                    <div class="bg-muted rounded-xl p-5">
                        <span class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-3"><?php esc_html_e('Weekly Schedule', 'evolution-fitness'); ?></span>
                        <div class="flex flex-col gap-1.5" id="ai-weekly-schedule-list">
                            <!-- Injected JS child items -->
                        </div>
                    </div>

                    <!-- Suggested Membership -->
                    <div class="bg-primary/5 border border-[#222222] rounded-xl p-5">
                        <span class="text-[11px] font-700 text-primary uppercase tracking-wider block mb-2"><?php esc_html_e('Suggested Membership', 'evolution-fitness'); ?></span>
                        <p class="text-sm font-600 text-foreground" id="ai-membership-plan">Membership Recommendation</p>
                    </div>

                    <!-- Book Trial Trigger link -->
                    <button command="show-modal" commandfor="dialog" class="btn-primary w-full py-4 rounded-xl text-[14px] font-700 tracking-wide text-center flex items-center justify-center gap-2">
                        <?php esc_html_e('Book Free Consultation', 'evolution-fitness'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

            </div>

        </div>

    </div>

    <div class="text-center mt-14 reveal">
        <p class="text-[#888888] text-base sm:text-lg sm:text-md max-w-xl mx-auto leading-relaxed">
            <?php esc_html_e('This is a general AI-generated guide, not medical advice. Please consult a doctor and our certified trainers before starting your plan.', 'evolution-fitness'); ?>
        </p>
    </div>
</section>