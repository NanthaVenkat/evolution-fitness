<?php
/**
 * Category archive fall-back - reuse archive.php
 *
 * @package Evolution_Fitness
 */
if (! defined('ABSPATH')) {
    exit;
}

get_header();
require locate_template('archive.php');
get_footer();
