<?php
/**
 * Project portfolio and photo gallery (used on /our-work/, /reviews/ and service pages).
 *
 * Only genuine PME Solar job photos are listed here. They already sit in the
 * Media Library on the live site.
 *
 * HOW TO ADD A PROJECT
 * 1. Upload the photo in Media → Add New.
 * 2. Copy its path after /wp-content/uploads/ (e.g. 2026/12/battery-byford.jpg).
 * 3. Add an entry below. Leave 'location' empty if you don't want to name a suburb.
 *    - category: solar, battery, electrical, ev, commercial (one main category)
 *    - tags:     other categories it should also appear under
 *    - source:   'pme' for your own photos, 'customer' for a photo a customer
 *                sent you or posted on Google *and gave permission to use*.
 *    - credit:   for customer photos, how they'd like to be credited (e.g. "Photo: Sue O.")
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'img'      => '2025/09/Solar-Banner.png',
		'title'    => 'Large rooftop solar array',
		'category' => 'solar',
		'tags'     => array( 'commercial' ),
		'location' => '',
		'text'     => 'Long, evenly spaced panel rows laid out to make the most of the available roof.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/Home-Square.png',
		'title'    => 'Garage battery and hybrid inverter set-up',
		'category' => 'battery',
		'tags'     => array( 'solar' ),
		'location' => '',
		'text'     => 'Battery stack, inverters and isolators mounted neatly in a residential garage, with bollard protection.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/Solar.png',
		'title'    => 'Two-storey home solar installation',
		'category' => 'solar',
		'tags'     => array(),
		'location' => '',
		'text'     => 'Panels split across multiple roof faces on a double-storey home.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/General-Electric.png',
		'title'    => 'Wall-mounted home battery',
		'category' => 'battery',
		'tags'     => array(),
		'location' => '',
		'text'     => 'A home battery installed and commissioned by the PME team.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/1.png',
		'title'    => 'Solar on a commercial-style building',
		'category' => 'commercial',
		'tags'     => array( 'solar' ),
		'location' => '',
		'text'     => 'Roof-mounted array on a steel-framed building.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/Charger.png',
		'title'    => 'Home EV charger installation',
		'category' => 'ev',
		'tags'     => array( 'electrical' ),
		'location' => '',
		'text'     => 'A wall-mounted EV charger, wired in and ready for daily charging.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/Contact-Us.png',
		'title'    => 'Single-storey residential system',
		'category' => 'solar',
		'tags'     => array(),
		'location' => '',
		'text'     => 'Black panels across the main roof faces of a new single-storey home.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/Sungrow.png',
		'title'    => 'Inverter and isolator installation',
		'category' => 'solar',
		'tags'     => array( 'electrical' ),
		'location' => '',
		'text'     => 'Inverter, isolators and labelling installed to standard.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2025/09/2.png',
		'title'    => 'Rural residential solar',
		'category' => 'solar',
		'tags'     => array(),
		'location' => '',
		'text'     => 'Solar for a home on a larger rural block.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/02/solar-system-installl2.jpg',
		'title'    => 'Panel installation on a tiled roof',
		'category' => 'solar',
		'tags'     => array(),
		'location' => '',
		'text'     => 'The PME crew fitting panels to a terracotta tiled roof.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/07/1-10.jpg',
		'title'    => 'Finished tiled-roof array',
		'category' => 'solar',
		'tags'     => array(),
		'location' => '',
		'text'     => 'A completed array with clean, straight rails on a tile roof.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/07/Solar-Inverter-Swap-Over-banner-1.jpg',
		'title'    => 'Inverter swap-over',
		'category' => 'solar',
		'tags'     => array( 'electrical' ),
		'location' => '',
		'text'     => 'Replacement inverter and isolators installed on a brick wall, with conduit run neatly.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/07/2-8.jpg',
		'title'    => 'Dual inverter installation',
		'category' => 'solar',
		'tags'     => array( 'electrical' ),
		'location' => '',
		'text'     => 'Two inverters installed side by side for a larger system.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/07/1-8.jpg',
		'title'    => 'Underground power run-in',
		'category' => 'electrical',
		'tags'     => array(),
		'location' => '',
		'text'     => 'Conduit laid in an open trench before backfilling.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/02/solar-system-installl.jpg',
		'title'    => 'Completed metal-roof array',
		'category' => 'solar',
		'tags'     => array(),
		'location' => '',
		'text'     => 'A finished residential array on a metal roof.',
		'source'   => 'pme',
	),
	array(
		'img'      => '2024/02/who-we-are2.jpg',
		'title'    => 'PME on site',
		'category' => 'electrical',
		'tags'     => array(),
		'location' => '',
		'text'     => 'The PME work van, on the way to another job.',
		'source'   => 'pme',
	),
);
