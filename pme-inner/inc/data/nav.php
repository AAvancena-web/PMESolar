<?php
/**
 * Main navigation. Uses the same URLs as the current site.
 *
 * "Services" opens a mega menu built from the groups below. Each group's
 * first link is its overview page.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'primary' => array(
		array( 'label' => 'Home', 'url' => '/' ),
		array( 'label' => 'About', 'url' => '/about-us/' ),
		array( 'label' => 'Services', 'url' => '/solar-systems-installer-perth/', 'mega' => true ),
		array( 'label' => 'Our Work', 'url' => '/our-work/' ),
		array( 'label' => 'Reviews', 'url' => '/reviews/' ),
		array( 'label' => 'Contact', 'url' => '/contact/' ),
	),

	'services' => array(
		array(
			'label' => 'Solar Systems',
			'icon'  => 'sun',
			'url'   => '/solar-systems-installer-perth/',
			'desc'  => 'Design, installation, repairs and upgrades',
			'children' => array(
				array( 'label' => 'Solar Panel Installation',  'url' => '/solar-panel-installation-perth/' ),
				array( 'label' => 'Solar System Installation', 'url' => '/solar-system-installation-perth/' ),
				array( 'label' => 'Solar System Repair',       'url' => '/solar-system-repair-perth/' ),
				array( 'label' => 'Solar Inverter Swap Over',  'url' => '/solar-inverter-swap-over-perth/' ),
			),
		),
		array(
			'label' => 'Battery Storage',
			'icon'  => 'battery',
			'url'   => '/solar-battery-storage-perth/',
			'desc'  => 'Store your solar for the evening',
			'children' => array(
				array( 'label' => 'Solar Battery Installation',   'url' => '/solar-battery-installation-perth/' ),
				array( 'label' => 'Solar Battery Storage System', 'url' => '/solar-battery-storage-system-perth/' ),
				array( 'label' => 'Tesla Battery Installation',   'url' => '/tesla-battery-installation-perth/' ),
			),
		),
		array(
			'label' => 'Electrical',
			'icon'  => 'bolt',
			'url'   => '/electrical-maintenance-perth/',
			'desc'  => 'Repairs, maintenance and installations',
			'children' => array(
				array( 'label' => 'Electrical Repairs',            'url' => '/electrical-repairs-perth/' ),
				array( 'label' => 'RCD Switch Installation',       'url' => '/rcd-installation-perth/' ),
				array( 'label' => 'Smoke Alarm Installation',      'url' => '/smoke-alarm-installation-perth/' ),
				array( 'label' => 'Downlight Installation',        'url' => '/downlights-installation-perth/' ),
				array( 'label' => 'Outdoor Lighting & Alarms',     'url' => '/outdoor-lighting-alarm-installation-perth/' ),
				array( 'label' => 'Electric Gate Installation',    'url' => '/electric-gate-installation-perth/' ),
				array( 'label' => 'Power Point Installation',      'url' => '/power-point-installation-perth/' ),
				array( 'label' => 'Data Point Installation',       'url' => '/data-point-installation-perth/' ),
				array( 'label' => 'TV Antenna Point Installation', 'url' => '/tv-antenna-point-installation-perth/' ),
				array( 'label' => 'Shed Fit Outs',                 'url' => '/shed-fit-out-perth/' ),
				array( 'label' => 'Underground Power Run Ins',     'url' => '/underground-power-run-ins-perth/' ),
			),
		),
		array(
			'label' => 'EV Chargers',
			'icon'  => 'plug',
			'url'   => '/ev-car-charger-installation-perth/',
			'desc'  => 'Home and commercial charging',
			'children' => array(),
		),
		array(
			'label' => 'Hot Water',
			'icon'  => 'drop',
			'url'   => '/hot-water-system-installation-perth/',
			'desc'  => 'Heat pump hot water systems',
			'children' => array(),
		),
	),
);
