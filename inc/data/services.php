<?php
/**
 * Content for the five main service landing pages.
 *
 * The array key matches the page slug so the existing URLs keep working.
 * Copy is rewritten from the current site; specific prices, package sizes and
 * product specs were left out because they go out of date. Add them back here
 * if you want them shown.
 */

defined( 'ABSPATH' ) || exit;

return array(

	/* ------------------------------------------------------------------ */
	'solar-systems-installer-perth' => array(
		'key'        => 'solar',
		'nav_label'  => 'Solar Systems',
		'eyebrow'    => 'Residential and commercial solar',
		'title'      => 'Solar Systems Designed Around How You Use Power',
		'lead'       => 'Accredited solar design and installation for Perth homes and businesses, sized from your actual usage, not a one-size-fits-all package.',
		'hero_img'   => '2025/09/Solar-Banner.png',
		'hero_alt'   => 'Rooftop solar array installed by PME Solar',
		'chips'      => array( 'Solar Accreditation Australia installers', 'Rebate paperwork handled', 'Itemised quotes' ),

		'intro' => array(
			'heading' => 'The right system starts with your numbers',
			'body'    => array(
				'Panel count is only part of the picture. We look at how many kilowatt-hours you use each day and when your demand peaks, then size the panels and inverter so the system covers both.',
				'For businesses, we match generation to your operating hours so more of your solar is used on site rather than exported for a small feed-in credit.',
			),
			'img'     => '2024/02/solar-system-installl2.jpg',
			'img_alt' => 'PME Solar crew installing panels on a tiled roof',
			'points'  => array( 'Homes, farms and rural properties', 'Workshops, offices and commercial roofs', 'Upgrades and additions to existing systems' ),
		),

		'benefits_heading' => 'Why Perth property owners go solar',
		'benefits' => array(
			array( 'icon' => 'bill',   'title' => 'Lower power bills',      'text' => 'Use the energy your roof makes during the day instead of buying it from the grid.' ),
			array( 'icon' => 'sun',    'title' => 'Made for WA sunshine',   'text' => 'Perth gets plenty of sun year round, which suits rooftop solar well.' ),
			array( 'icon' => 'battery','title' => 'Battery ready',          'text' => 'We can set your system up so adding a battery later is simple.' ),
			array( 'icon' => 'chart',  'title' => 'See what you generate',  'text' => 'App-based monitoring shows production and usage in real time. We set it up and show you how it works.' ),
		),

		'offer_heading' => 'Panels and inverters we install',
		'offer_lead'    => 'We stick with established, Tier 1 manufacturers that back their products with solid warranties and local support.',
		'offers' => array(
			array( 'title' => 'Solar panels', 'text' => 'Tier 1 panels from manufacturers such as Trina Solar and Jinko Solar, chosen for reliability and long performance warranties.' ),
			array( 'title' => 'String and hybrid inverters', 'text' => 'Fronius, Sungrow and GoodWe inverters, including hybrid models that make adding a battery straightforward.' ),
			array( 'title' => 'Repairs and inverter swap-overs', 'text' => 'Faulty or ageing inverter? We test, diagnose and replace it so your system is producing again.' ),
			array( 'title' => 'System upgrades', 'text' => 'Replace older panels, add capacity or reconfigure an existing system to suit how your household has changed.' ),
		),
		'subpages' => array(
			array( 'label' => 'Solar panel installation',  'url' => '/solar-panel-installation-perth/' ),
			array( 'label' => 'Solar system installation', 'url' => '/solar-system-installation-perth/' ),
			array( 'label' => 'Solar system repair',       'url' => '/solar-system-repair-perth/' ),
			array( 'label' => 'Solar inverter swap-over',  'url' => '/solar-inverter-swap-over-perth/' ),
		),

		'process_heading' => 'From first call to switch-on',
		'process' => array(
			array( 'title' => 'Assess', 'text' => 'We look at your bills, roof and energy usage, on site or over the phone.' ),
			array( 'title' => 'Design and quote', 'text' => 'You get a system designed for your property and an itemised quote with eligible rebates built in.' ),
			array( 'title' => 'Install', 'text' => 'Our licensed, accredited team installs the system safely and leaves the site clean.' ),
			array( 'title' => 'Handover and support', 'text' => 'We connect the monitoring app, walk you through it and stay on hand afterwards.' ),
		),

		'gallery'     => 'solar',
		'review_tags' => array( 'solar', 'inverter' ),
		'faqs' => array(
			array( 'q' => 'How much does a solar system cost in Perth?', 'a' => 'It depends on system size, panel and inverter choice, roof type and whether you add a battery. We give every customer an itemised quote with eligible rebates already applied, so you can see exactly what you are paying for.' ),
			array( 'q' => 'What size system do I need?', 'a' => 'We size systems from your actual daily usage and peak demand, which we work out from your power bills and a look at the property. Bigger is not always better if the extra power would mostly be exported.' ),
			array( 'q' => 'Do you take care of rebates and paperwork?', 'a' => 'Yes. Eligible rebates are built into your quote and we handle the paperwork and connection applications, so there is nothing extra for you to claim.' ),
			array( 'q' => 'Can you fix or replace my existing inverter?', 'a' => 'Yes. We diagnose faulty systems and regularly swap out failed or outdated inverters, including on systems we did not originally install.' ),
			array( 'q' => 'Do you install solar on commercial buildings?', 'a' => 'Yes. We install solar for workshops, offices and other commercial properties as well as homes, rural properties and sheds.' ),
		),
		'cta_heading' => 'Find out what solar could do for your property',
	),

	/* ------------------------------------------------------------------ */
	'solar-battery-storage-perth' => array(
		'key'        => 'battery',
		'nav_label'  => 'Battery Storage',
		'eyebrow'    => 'Solar battery storage',
		'title'      => 'Keep Your Solar Power for When You Need It',
		'lead'       => 'Home and business battery systems that store your excess solar for the evening, and can keep essential circuits running in a power outage.',
		'hero_img'   => '2025/09/Home-Square.png',
		'hero_alt'   => 'Battery and inverters installed in a garage by PME Solar',
		'chips'      => array( 'New systems and retrofits', 'Rebates built into your quote', 'App set-up included' ),

		'intro' => array(
			'heading' => 'How solar battery storage works',
			'body'    => array(
				'Your panels make DC power, which the inverter turns into AC power for your home. During the day, any power you are not using goes into the battery instead of being sent to the grid for a small feed-in credit.',
				'After sunset, the house draws from the battery first. With the right set-up, the battery can also detect a grid outage and power selected circuits until the grid comes back.',
			),
			'img'     => '2025/09/General-Electric.png',
			'img_alt' => 'Home battery installed on a garage wall by PME Solar',
			'points'  => array( 'Add a battery to an existing solar system', 'Install solar and battery together', 'Backup power options for outages' ),
		),

		'benefits_heading' => 'What a battery gives you',
		'benefits' => array(
			array( 'icon' => 'moon',    'title' => 'Solar after dark',   'text' => 'Run your home at night on energy your panels made during the day.' ),
			array( 'icon' => 'bill',    'title' => 'Buy less from the grid', 'text' => 'Store excess solar instead of exporting it, and use more of what you generate.' ),
			array( 'icon' => 'shield',  'title' => 'Backup in an outage', 'text' => 'Compatible systems can switch over automatically and keep key circuits on.' ),
			array( 'icon' => 'chart',   'title' => 'Real-time monitoring', 'text' => 'Track charge, usage and savings in the manufacturer’s app. We set it up before we leave.' ),
		),

		'offer_heading' => 'Battery systems we install',
		'offer_lead'    => 'We recommend a battery based on your usage, your existing inverter and whether backup matters to you.',
		'offers' => array(
			array( 'title' => 'Tesla Powerwall', 'text' => 'A well-known, all-in-one home battery with outage detection and an easy-to-use app. Floor or wall mounted, indoors or outdoors.' ),
			array( 'title' => 'Sungrow batteries', 'text' => 'Modular batteries designed for self-consumption, backup and load shifting. Suitable for new installs and retrofits.' ),
			array( 'title' => 'Sigenergy systems', 'text' => 'Integrated solar, battery and gateway systems for homes that want everything in one ecosystem.' ),
			array( 'title' => 'Retrofits to existing solar', 'text' => 'Already have panels? We check your current inverter and recommend the simplest way to add storage.' ),
		),
		'subpages' => array(
			array( 'label' => 'Solar battery installation',   'url' => '/solar-battery-installation-perth/' ),
			array( 'label' => 'Solar battery storage systems', 'url' => '/solar-battery-storage-system-perth/' ),
			array( 'label' => 'Tesla battery installation',    'url' => '/tesla-battery-installation-perth/' ),
		),

		'process_heading' => 'How we install your battery',
		'process' => array(
			array( 'title' => 'Usage review', 'text' => 'We look at when you use power and what your current system produces.' ),
			array( 'title' => 'Recommendation', 'text' => 'You get a battery size and brand recommendation with an itemised quote and eligible rebates applied.' ),
			array( 'title' => 'Installation', 'text' => 'We install, connect and commission the battery, and look after the paperwork.' ),
			array( 'title' => 'App walkthrough', 'text' => 'We connect the monitoring app and show you how to read it before we leave.' ),
		),

		'gallery'     => 'battery',
		'review_tags' => array( 'battery' ),
		'faqs' => array(
			array( 'q' => 'Do I need a battery with my solar system?', 'a' => 'Not always. A battery makes the most sense if you export a lot of solar during the day and use most of your power in the evening. We will tell you honestly whether it is worth it for your household.' ),
			array( 'q' => 'Can you add a battery to my existing solar?', 'a' => 'In most cases, yes. It depends on your current inverter. We check your system and recommend the simplest option, which may be a battery with its own inverter or a hybrid inverter upgrade.' ),
			array( 'q' => 'Will a battery keep my power on during an outage?', 'a' => 'Many systems can, but backup has to be designed in. We will explain which circuits can be backed up and what is involved before you decide.' ),
			array( 'q' => 'Are there rebates for home batteries?', 'a' => 'There are currently rebates available for eligible home batteries. We check your eligibility, build the rebate into your quote and handle the paperwork for you.' ),
			array( 'q' => 'How big a battery do I need?', 'a' => 'We size it from your evening and overnight usage and how much excess solar you have to store. Too small and it runs flat early; too big and you pay for capacity you will not use.' ),
		),
		'cta_heading' => 'Ask us whether a battery is right for you',
	),

	/* ------------------------------------------------------------------ */
	'electrical-maintenance-perth' => array(
		'key'        => 'electrical',
		'nav_label'  => 'Electrical',
		'eyebrow'    => 'Residential and commercial electrical',
		'title'      => 'Electrical Work Done Safely and Done Properly',
		'lead'       => 'Repairs, maintenance, switchboards, lighting and new installations from a licensed electrical contractor (EC 12233) with more than 15 years in the trade.',
		'hero_img'   => '2025/09/Sungrow.png',
		'hero_alt'   => 'Electrical isolators and inverter installed and labelled by PME',
		'chips'      => array( 'Licensed EC 12233', 'Fully insured', 'Homes and businesses' ),

		'intro' => array(
			'heading' => 'No job too big or too small',
			'body'    => array(
				'From a faulty light switch to a complete switchboard upgrade, we look after electrical work for homes, investment properties, offices and commercial sites across Perth and surrounds.',
				'For businesses, we can arrange programmed maintenance including RCD testing, emergency lighting testing and inspections that pick up problems before they become a danger.',
			),
			'img'     => '2024/07/Solar-Inverter-Swap-Over-banner-1.jpg',
			'img_alt' => 'Neat electrical installation on a brick wall by PME',
			'points'  => array( 'New builds and renovations', 'Repairs and fault finding', 'Programmed maintenance for businesses' ),
		),

		'benefits_heading' => 'What you can expect',
		'benefits' => array(
			array( 'icon' => 'shield', 'title' => 'Safety first',          'text' => 'Every job is completed to Australian standards by licensed electricians.' ),
			array( 'icon' => 'clock',  'title' => 'On time',               'text' => 'We turn up when we say we will and keep you updated if anything changes.' ),
			array( 'icon' => 'check',  'title' => 'Tidy workmanship',      'text' => 'Neat cabling, clear labelling and a clean site when we leave.' ),
			array( 'icon' => 'bill',   'title' => 'Clear pricing',         'text' => 'You know what the job will cost before we start.' ),
		),

		'offer_heading' => 'Electrical services',
		'offer_lead'    => 'Our most requested electrical work. If you do not see what you need, call us.',
		'offers' => array(
			array( 'title' => 'Repairs and fault finding', 'text' => 'Tripping power, dead circuits, faulty switches and fuse box problems, traced and fixed.', 'url' => '/electrical-repairs-perth/' ),
			array( 'title' => 'Switchboards and safety switches', 'text' => 'Switchboard upgrades and RCD (safety switch) installation to protect people and property.', 'url' => '/rcd-installation-perth/' ),
			array( 'title' => 'Smoke alarms', 'text' => 'Supply, installation and replacement of compliant smoke alarms for homes and rentals.', 'url' => '/smoke-alarm-installation-perth/' ),
			array( 'title' => 'Lighting', 'text' => 'LED downlights, ceiling fans, and outdoor and security lighting.', 'url' => '/downlights-installation-perth/' ),
			array( 'title' => 'Power, data and TV points', 'text' => 'Extra power points, data points and TV antenna points where you need them.', 'url' => '/power-point-installation-perth/' ),
			array( 'title' => 'Sheds, gates and underground power', 'text' => 'Shed fit-outs, electric gate wiring and underground power run-ins.', 'url' => '/shed-fit-out-perth/' ),
		),
		'subpages' => array(
			array( 'label' => 'Electrical repairs',          'url' => '/electrical-repairs-perth/' ),
			array( 'label' => 'RCD switch installation',     'url' => '/rcd-installation-perth/' ),
			array( 'label' => 'Smoke alarm installation',    'url' => '/smoke-alarm-installation-perth/' ),
			array( 'label' => 'Downlight installation',      'url' => '/downlights-installation-perth/' ),
			array( 'label' => 'Outdoor lighting and alarms', 'url' => '/outdoor-lighting-alarm-installation-perth/' ),
			array( 'label' => 'Electric gate installation',  'url' => '/electric-gate-installation-perth/' ),
			array( 'label' => 'Power point installation',    'url' => '/power-point-installation-perth/' ),
			array( 'label' => 'Data point installation',     'url' => '/data-point-installation-perth/' ),
			array( 'label' => 'TV antenna point installation','url' => '/tv-antenna-point-installation-perth/' ),
			array( 'label' => 'Shed fit-outs',               'url' => '/shed-fit-out-perth/' ),
			array( 'label' => 'Underground power run-ins',   'url' => '/underground-power-run-ins-perth/' ),
		),

		'process_heading' => 'How it works',
		'process' => array(
			array( 'title' => 'Tell us what is happening', 'text' => 'Call or send the form with a description and, if you can, a photo.' ),
			array( 'title' => 'Clear quote', 'text' => 'We confirm the scope and price before any work starts.' ),
			array( 'title' => 'Job done properly', 'text' => 'A licensed electrician completes the work, tests it and cleans up.' ),
		),

		'gallery'     => 'electrical',
		'review_tags' => array( 'electrical', 'repair' ),
		'faqs' => array(
			array( 'q' => 'Are you licensed and insured?', 'a' => 'Yes. Power Motive Electrical Pty Ltd is a licensed electrical contractor (EC 12233) and is fully insured.' ),
			array( 'q' => 'Do you do small jobs?', 'a' => 'Yes. Plenty of our work is a single light, power point or fault. No job is too small.' ),
			array( 'q' => 'Do I need an RCD (safety switch)?', 'a' => 'Safety switches cut power quickly when they detect a fault and can prevent electric shock. If your home does not have them on all circuits, we can check your switchboard and advise what is needed.' ),
			array( 'q' => 'Can you help outside business hours?', 'a' => 'Our office hours are Monday to Friday, 9am to 5pm, but we know electrical problems do not keep office hours. Call us and we will do our best to help.' ),
			array( 'q' => 'Do you work on commercial properties?', 'a' => 'Yes. We handle commercial installations, repairs and programmed maintenance, including RCD and emergency lighting testing.' ),
		),
		'cta_heading' => 'Need an electrician? Speak with our team',
	),

	/* ------------------------------------------------------------------ */
	'ev-car-charger-installation-perth' => array(
		'key'        => 'ev',
		'nav_label'  => 'EV Chargers',
		'eyebrow'    => 'EV charger installation',
		'title'      => 'Charge Your EV at Home, Powered by Your Solar',
		'lead'       => 'Home and commercial EV charger installation, set up to work with your solar and battery so you can charge on sunshine.',
		'hero_img'   => '2025/09/Charger.png',
		'hero_alt'   => 'EV charger installed on a garage wall by PME Solar',
		'chips'      => array( 'Home and business chargers', 'Solar-aware charging', 'Licensed installation' ),

		'intro' => array(
			'heading' => 'Faster, smarter charging than a power point',
			'body'    => array(
				'A dedicated wall charger is quicker and safer than charging from a standard power point. We check your switchboard and supply, recommend a charger to suit your car and driving, and install it properly.',
				'If you have solar, many chargers can prioritise excess solar so more of your driving runs on energy from your own roof.',
			),
			'img'     => '2025/09/Charger.png',
			'img_alt' => 'PME electrician beside a newly installed EV charger',
			'points'  => array( 'Single and three-phase homes', 'Wall-mounted or pedestal chargers', 'Workplace and commercial charging' ),
		),

		'benefits_heading' => 'Why install a home charger',
		'benefits' => array(
			array( 'icon' => 'bolt',  'title' => 'Faster charging',      'text' => 'Top up overnight or in a few hours instead of all day.' ),
			array( 'icon' => 'sun',   'title' => 'Charge on solar',      'text' => 'Solar-aware chargers can use your excess daytime generation.' ),
			array( 'icon' => 'phone', 'title' => 'App control',          'text' => 'Schedule charging, track energy use and get alerts from your phone.' ),
			array( 'icon' => 'shield','title' => 'Installed safely',     'text' => 'Correct cabling, protection and switchboard checks by licensed electricians.' ),
		),

		'offer_heading' => 'Charging options',
		'offer_lead'    => 'We recommend a charger based on your car, your power supply and whether you have solar.',
		'offers' => array(
			array( 'title' => 'Home chargers', 'text' => 'Wall-mounted or floor-standing chargers compatible with battery EVs and plug-in hybrids, with built-in safety features.' ),
			array( 'title' => 'Solar-integrated charging', 'text' => 'Chargers that work with your solar and battery so you can charge from excess generation.' ),
			array( 'title' => 'Commercial charging', 'text' => 'Higher-capacity chargers for workplaces, fleets and customer car parks, sized to your site.' ),
			array( 'title' => 'Tesla chargers', 'text' => 'Supply and installation of Tesla wall connectors if that is what you are after.' ),
		),
		'subpages' => array(),

		'process_heading' => 'How we install your charger',
		'process' => array(
			array( 'title' => 'Site check', 'text' => 'We check your switchboard, supply and the best spot for the charger.' ),
			array( 'title' => 'Recommendation and quote', 'text' => 'You get a charger recommendation and a clear, itemised price.' ),
			array( 'title' => 'Installation', 'text' => 'We install, test and connect the charger to its app.' ),
		),

		'gallery'     => 'ev',
		'review_tags' => array( 'ev' ),
		'faqs' => array(
			array( 'q' => 'Can you install an EV charger with my solar system?', 'a' => 'Yes. We install home and business EV chargers and can integrate them with your solar and battery set-up.' ),
			array( 'q' => 'Will a charger work with my car?', 'a' => 'The chargers we install work with a wide range of battery EVs and plug-in hybrids. Tell us your make and model and we will confirm.' ),
			array( 'q' => 'Do I need three-phase power?', 'a' => 'No. Single-phase homes can have a fast home charger. Three-phase allows higher charging speeds. We check your supply and recommend accordingly.' ),
			array( 'q' => 'Do you install chargers for businesses?', 'a' => 'Yes. We install commercial chargers for workplaces and customer parking, sized to your site and expected use.' ),
		),
		'cta_heading' => 'Get a quote for your EV charger',
	),

	/* ------------------------------------------------------------------ */
	'hot-water-system-installation-perth' => array(
		'key'        => 'hotwater',
		'nav_label'  => 'Hot Water',
		'eyebrow'    => 'Energy-efficient hot water',
		'title'      => 'Heat Pump Hot Water That Works With Your Solar',
		'lead'       => 'Heat pump hot water systems that use far less electricity than a conventional electric storage tank, and pair well with rooftop solar.',
		'hero_img'   => '2025/09/Contact-Us.png',
		'hero_alt'   => 'Perth home with rooftop solar installed by PME Solar',
		'chips'      => array( 'Heat pump systems', 'Solar integration', 'Licensed installation' ),

		'intro' => array(
			'heading' => 'How a heat pump heats water',
			'body'    => array(
				'Instead of heating water directly with an element, a heat pump draws warmth from the surrounding air and transfers it into the tank, a bit like a reverse air conditioner. That uses a fraction of the electricity.',
				'We install iStore heat pump systems. Paired with solar and set to run during the day, your hot water can be heated largely by your own panels.',
			),
			'img'     => '2026/11/IMG_4776.jpg',
			'img_alt' => 'Cutaway diagram of an iStore heat pump hot water system',
			'points'  => array( 'Replace an old electric or gas unit', 'Set it to run on daytime solar', 'Modes for holidays and busy households' ),
		),

		'benefits_heading' => 'Why switch to a heat pump',
		'benefits' => array(
			array( 'icon' => 'bill',  'title' => 'Lower running costs', 'text' => 'Heat pumps use much less electricity than conventional electric storage systems.' ),
			array( 'icon' => 'sun',   'title' => 'Pairs with solar',    'text' => 'Schedule heating during the day to use your own solar power.' ),
			array( 'icon' => 'leaf',  'title' => 'Lower emissions',     'text' => 'Less electricity means a smaller carbon footprint for your home.' ),
			array( 'icon' => 'cog',   'title' => 'Flexible modes',      'text' => 'Adjust for guests, holidays and changing seasons.' ),
		),

		'offer_heading' => 'What we offer',
		'offer_lead'    => '',
		'offers' => array(
			array( 'title' => 'iStore heat pump systems', 'text' => 'Supply and installation of iStore air-to-water heat pump hot water systems.' ),
			array( 'title' => 'Solar timer set-up', 'text' => 'We set your system to heat during peak solar hours so it runs on your own generation.' ),
			array( 'title' => 'Replacement of old units', 'text' => 'Removal of your existing hot water system and installation of the new one.' ),
		),
		'subpages' => array(),

		'process_heading' => 'Installation process',
		'process' => array(
			array( 'title' => 'Assess', 'text' => 'We look at your household size, current system and where the unit will go.' ),
			array( 'title' => 'Quote', 'text' => 'You get a clear quote with any eligible rebates applied.' ),
			array( 'title' => 'Install and set up', 'text' => 'We install the system and set its timer to make the most of your solar.' ),
		),

		'gallery'     => 'solar',
		'review_tags' => array( 'hotwater', 'solar' ),
		'faqs' => array(
			array( 'q' => 'How much can a heat pump save?', 'a' => 'Heat pumps use significantly less electricity than conventional electric storage systems. Actual savings depend on your household size, usage and whether the system runs on solar. We can talk through your situation.' ),
			array( 'q' => 'Does it work in winter?', 'a' => 'Yes. Heat pumps keep working in cooler weather. They simply work a little harder when the air is colder.' ),
			array( 'q' => 'Can it run on my solar?', 'a' => 'Yes. We set the system to heat during the day so it uses power from your panels.' ),
			array( 'q' => 'Are there rebates for heat pumps?', 'a' => 'Eligible heat pump systems may attract rebates. We check what applies and include it in your quote.' ),
		),
		'cta_heading' => 'Ask us about heat pump hot water',
	),
);
