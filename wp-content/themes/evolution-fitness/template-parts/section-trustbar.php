<?php

/**
 * Template part for displaying the Trust/Stats Bar
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Dynamic experience calculation (defaults to current year - 2011)
$calculated_experience = (int) date('Y') - 2011;

// Default static stats configuration
$default_stats = array(
    array(
        'target'  => 5000,
        'suffix'  => '+',
        'label'   => esc_html__('Members Trained', 'evolution-fitness'),
        'icon'    => '👥',
        'decimal' => 'false'
    ),
    array(
        'target'  => $calculated_experience,
        'suffix'  => '+',
        'label'   => esc_html__('Years Experience', 'evolution-fitness'),
        'icon'    => '🏆',
        'decimal' => 'false'
    ),
    array(
        'target'  => 4.9,
        'suffix'  => '★',
        'label'   => esc_html__('Google Rating', 'evolution-fitness'),
        'icon'    => '⭐',
        'decimal' => 'true'
    ),
    array(
        'target'  => 100,
        'suffix'  => '+',
        'label'   => esc_html__('Transformations', 'evolution-fitness'),
        'icon'    => '💪',
        'decimal' => 'false'
    ),
    array(
        'target'  => 12,
        'suffix'  => '',
        'label'   => esc_html__('Certified Trainers', 'evolution-fitness'),
        'icon'    => '🎓',
        'decimal' => 'false'
    ),
);

// ACF Repeater check
$acf_stats = get_field('stats_list');
$stats     = array();

if (! empty($acf_stats) && is_array($acf_stats)) {
    foreach ($acf_stats as $item) {
        $is_decimal = ! empty($item['is_decimal']) ? 'true' : 'false';

        $stats[] = array(
            'target'  => $item['stat_target'],
            'suffix'  => $item['stat_suffix'],
            'label'   => $item['stat_label'],
            'icon'    => $item['stat_icon'],
            'decimal' => $is_decimal,
        );
    }
} else {
    $stats = $default_stats;
}
?>
<section class="bg-[#141414] border-y py-14" style="border-color: #8080803b;">
    <div class="max-w-[1200px] mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
            <?php foreach ($stats as $index => $stat) : ?>
                <div class="reveal trustbar-wrapper flex flex-col items-center text-center gap-2 stagger-<?php echo esc_attr($index + 1); ?>">
                    <!-- Icon -->
                    <?php if (! empty($stat['icon'])) : ?>
                        <span class="text-2xl mb-1" role="img" aria-hidden="true"><?php echo esc_html($stat['icon']); ?></span>
                    <?php endif; ?>

                    <!-- Number (Animated by GSAP) -->
                    <span class="stat-count-num text-4xl lg:text-5xl font-800 text-primary tabular-nums"
                        data-target="<?php echo esc_attr($stat['target']); ?>"
                        data-suffix="<?php echo esc_attr($stat['suffix']); ?>"
                        data-decimal="<?php echo esc_attr($stat['decimal']); ?>">
                        0<?php echo esc_html($stat['suffix']); ?>
                    </span>

                    <!-- Label -->
                    <?php if (! empty($stat['label'])) : ?>
                        <span class="text-sm text-[#888888] font-500 leading-tight"><?php echo esc_html($stat['label']); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statElement = document.querySelector('.trustbar-wrapper:first-child .stat-count-num');
        if (!statElement) return;
        // Monthly increment array
        const monthlyTrained = [30, 25, 50];

        const sartYear = 2026;
        const startMonth = 7;

        const currentDate = new Date();
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth();

        // Calculate total elapsed months since start date
        const elapsedMonths = (currentYear - startYear) * 12 + (currentMonth - startMonth);

        if (elapsedMonths > 0) {
            let additionalCount = 0;

            // Sum up additional members based on elapsed months
            for (let i = 0; i < elapsedMonths; i++) {
                // Loop through array iteratively if elapsedMonths exceeds array length
                additionalCount += monthlyTrained[i % monthlyTrained.length];
            }

            // Get base target from data attribute
            const baseTarget = parseFloat(statElement.getAttribute('data-target')) || 0;
            const newTarget = baseTarget + additionalCount;

            // Update attribute so GSAP/counter script picks up the updated number
            statElement.setAttribute('data-target', newTarget);
        }

    })
</script>