<?php
/**
 * Section: Statistics / Counters
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$stats = apply_filters('spa_custom_stats', array(
    array(
        'number' => '250+',
        'label'  => __('Projects Completed', 'spa-custom'),
    ),
    array(
        'number' => '50+',
        'label'  => __('Happy Clients', 'spa-custom'),
    ),
    array(
        'number' => '15+',
        'label'  => __('Team Members', 'spa-custom'),
    ),
    array(
        'number' => '10+',
        'label'  => __('Years Experience', 'spa-custom'),
    ),
));
?>

<section id="stats" class="section section-stats">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($stats as $stat) : ?>
                <div class="stat-item">
                    <span class="stat-number"><?php echo esc_html($stat['number']); ?></span>
                    <span class="stat-label"><?php echo esc_html($stat['label']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
