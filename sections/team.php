<?php
/**
 * Section: Team Members
 *
 * @package SPA_Custom
 */

defined('ABSPATH') || exit;

$team = apply_filters('spa_custom_team', array(
    array(
        'name' => 'Alex Morgan',
        'role' => __('Lead Developer', 'spa-custom'),
        'bio'  => __('Full-stack developer with 12 years of experience in web technologies.', 'spa-custom'),
    ),
    array(
        'name' => 'Sophie Laurent',
        'role' => __('UX Designer', 'spa-custom'),
        'bio'  => __('Passionate about creating intuitive and beautiful user experiences.', 'spa-custom'),
    ),
    array(
        'name' => 'James Wilson',
        'role' => __('Project Manager', 'spa-custom'),
        'bio'  => __('Keeps projects on track and ensures client satisfaction at every step.', 'spa-custom'),
    ),
    array(
        'name' => 'Maria Santos',
        'role' => __('DevOps Engineer', 'spa-custom'),
        'bio'  => __('Infrastructure specialist ensuring maximum uptime and performance.', 'spa-custom'),
    ),
));
?>

<section id="team" class="section section-team">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Meet Our Team', 'spa-custom'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Talented professionals dedicated to your success.', 'spa-custom'); ?></p>
        </div>

        <div class="team-grid">
            <?php foreach ($team as $member) : ?>
                <div class="team-card">
                    <div class="team-avatar">
                        <img src="<?php echo esc_url(spa_custom_placeholder_svg(200, 200, mb_substr($member['name'], 0, 2), '#f3f4f6', '#6b7280')); ?>"
                             alt="<?php echo esc_attr($member['name']); ?>"
                             width="200" height="200" loading="lazy">
                    </div>
                    <h3 class="team-name"><?php echo esc_html($member['name']); ?></h3>
                    <span class="team-role"><?php echo esc_html($member['role']); ?></span>
                    <p class="team-bio"><?php echo esc_html($member['bio']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
