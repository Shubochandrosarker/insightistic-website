<?php
/**
 * Must-use loader for the Insightistic Giveaway Landing drop-in.
 *
 * WordPress only auto-loads PHP at the TOP level of mu-plugins, so this
 * top-level file requires the real plugin from its subfolder. Deploy:
 *   mu-plugins/insightistic-giveaway-landing-loader.php
 *   mu-plugins/insightistic-giveaway-landing/  (plugin + landing.php + css)
 */

require __DIR__ . '/insightistic-giveaway-landing/insightistic-giveaway-landing.php';
