<?php
/**
 * Must-use loader for the Insightistic Giveaway Landing plugin.
 *
 * WordPress only auto-loads PHP files at the TOP level of mu-plugins, so
 * this one-line drop-in requires the real plugin from its subfolder. Deploy
 * both paths via the Hostinger files API:
 *   mu-plugins/insightistic-giveaway-landing-loader.php
 *   mu-plugins/insightistic-giveaway-landing/  (plugin + landing + css)
 */

require __DIR__ . '/insightistic-giveaway-landing/insightistic-giveaway-landing.php';
