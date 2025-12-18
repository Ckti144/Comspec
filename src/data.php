<?php

// Static seed data – can later be replaced with DB queries

$specCategories = [
    [
        'key' => 'cpu',
        'name' => 'Processor (CPU)',
        'icon' => '⚙️',
        'price' => 1500,
        'description' => 'Multi-core processors for everyday to high-end workloads.',
        'details' => [
            'Brands' => 'Intel, AMD',
            'Models' => 'Intel Core i3 / i5 / i7 / i9, AMD Ryzen 3 / 5 / 7 / 9',
            'Clock Speed' => '2.0 GHz – 5.0 GHz',
            'Cores' => 'Dual-core, Quad-core, Hexa-core, Octa-core',
        ],
        'image' => 'assets/images/cpu.jpg',
    ],
    [
        'key' => 'gpu',
        'name' => 'Graphics Card (GPU)',
        'icon' => '🎮',
        'price' => 10000,
        'description' => 'Dedicated graphics for gaming, design, and rendering.',
        'details' => [
            'Brands' => 'Nvidia, AMD',
            'Models' => 'Nvidia GTX / RTX, AMD Radeon',
            'Memory' => '4GB, 6GB, 8GB VRAM',
        ],
        'image' => 'assets/images/gpu.jpg',
    ],
    [
        'key' => 'ram',
        'name' => 'RAM',
        'icon' => '📶',
        'price' => 3400,
        'description' => 'High-speed memory for smooth multitasking and performance.',
        'details' => [
            'Capacity' => '4GB, 8GB, 16GB, 32GB, 64GB',
            'Type' => 'DDR4, DDR5',
            'Speed' => '2400 MHz, 3200 MHz, 3600 MHz',
        ],
        'image' => 'assets/images/ram.jpg',
    ],
    [
        'key' => 'storage',
        'name' => 'Storage',
        'icon' => '💾',
        'price' => 1500,
        'description' => 'Fast and reliable storage for your operating system and files.',
        'details' => [
            'Type' => 'HDD, SSD, NVMe SSD',
            'Capacity' => '500GB, 1TB, 2TB, 4TB',
            'Speed' => '5400 / 7200 RPM (HDD), 500 MB/s (SSD), 2000 MB/s (NVMe)',
        ],
        'image' => 'assets/images/storage.jpg',
    ],
    [
        'key' => 'display',
        'name' => 'Display',
        'icon' => '🖥️',
        'price' => 5000,
        'description' => 'High-resolution laptop displays for work and play.',
        'details' => [
            'Size' => '13.3”, 15.6”, 17.3”',
            'Resolution' => 'Full HD, 4K, HD',
            'Panel Type' => 'IPS, OLED, LED',
        ],
        'image' => 'assets/images/display.jpg',
    ],
    [
        'key' => 'os',
        'name' => 'Operating System',
        'icon' => '🧩',
        'price' => 1800,
        'description' => 'Modern operating systems tuned for productivity and gaming.',
        'details' => [
            'Windows' => 'Windows 10, Windows 11',
            'MacOS' => 'For Apple laptops',
            'Linux' => 'Custom distributions',
        ],
        'image' => 'assets/images/os.jpg',
    ],
    [
        'key' => 'battery',
        'name' => 'Battery',
        'icon' => '🔋',
        'price' => 1300,
        'description' => 'High-capacity batteries for long-lasting mobility.',
        'details' => [
            'Capacity' => '35Wh, 50Wh, 70Wh, 100Wh',
            'Backup' => '5–10 hours depending on model',
        ],
        'image' => 'assets/images/battery.jpg',
    ],
    [
        'key' => 'ports',
        'name' => 'Ports',
        'icon' => '🔌',
        'price' => 500,
        'description' => 'Essential connectivity for peripherals and displays.',
        'details' => [
            'USB' => 'USB 3.0, USB-C, USB 2.0',
            'Video' => 'HDMI',
            'Audio' => '3.5mm audio jack',
            'Network' => 'Ethernet port',
        ],
        'image' => 'assets/images/ports.jpg',
    ],
    [
        'key' => 'connectivity',
        'name' => 'Connectivity',
        'icon' => '📡',
        'price' => 1900,
        'description' => 'Wireless connectivity for modern devices.',
        'details' => [
            'Wi-Fi' => 'Wi-Fi 5 (802.11ac), Wi-Fi 6 (802.11ax)',
            'Bluetooth' => 'Bluetooth 4.0, 4.2, 5.0',
        ],
        'image' => 'assets/images/connectivity.jpg',
    ],
    [
        'key' => 'input',
        'name' => 'Keyboard & Trackpad',
        'icon' => '⌨️',
        'price' => 500,
        'description' => 'Comfortable typing and precise pointing devices.',
        'details' => [
            'Keyboard' => 'Backlit, Standard, Ergonomic',
            'Trackpad' => 'Multi-touch, Precision',
        ],
        'image' => 'assets/images/input.jpg',
    ],
    [
        'key' => 'build',
        'name' => 'Build & Design',
        'icon' => '🧱',
        'price' => 500,
        'description' => 'Durable chassis and lightweight materials.',
        'details' => [
            'Material' => 'Plastic, Aluminum, Carbon Fiber',
            'Weight' => '1kg – 3kg (laptops)',
        ],
        'image' => 'assets/images/build.jpg',
    ],
    [
        'key' => 'webcam',
        'name' => 'Webcam',
        'icon' => '📷',
        'price' => 800,
        'description' => 'HD webcams for meetings and streaming.',
        'details' => [
            'Resolution' => '720p, 1080p (HD, Full HD)',
        ],
        'image' => 'assets/images/webcam.jpg',
    ],
    [
        'key' => 'audio',
        'name' => 'Audio',
        'icon' => '🔊',
        'price' => 900,
        'description' => 'Rich, clear sound and noise-cancelling microphones.',
        'details' => [
            'Speakers' => 'Stereo speakers, Dolby Audio, DTS Sound',
            'Microphone' => 'Built-in, noise-cancelling',
        ],
        'image' => 'assets/images/audio.jpg',
    ],
    [
        'key' => 'cooling',
        'name' => 'Cooling System',
        'icon' => '❄️',
        'price' => 750,
        'description' => 'Efficient cooling for sustained performance.',
        'details' => [
            'Air Cooling' => 'CPU fan, case fans',
            'Liquid Cooling' => 'AIO liquid cooling',
        ],
        'image' => 'assets/images/cooling.jpg',
    ],
    [
        'key' => 'optical',
        'name' => 'Optical Drive',
        'icon' => '💿',
        'price' => 500,
        'description' => 'DVD / Blu-ray drives for archival and media.',
        'details' => [
            'Drives' => 'DVD, Blu-ray (optional)',
        ],
        'image' => 'assets/images/optical.jpg',
    ],
    [
        'key' => 'extras',
        'name' => 'Additional Features',
        'icon' => '✨',
        'price' => 1500,
        'description' => 'Premium extras for productivity and gaming.',
        'details' => [
            'Security' => 'Fingerprint reader',
            'Display' => 'Touchscreen',
            'Aesthetics' => 'RGB lighting',
            'Performance' => 'VR-Ready',
        ],
        'image' => 'assets/images/extras.jpg',
    ],
];

// Simple stock and sales overview (could be backed by a DB later)
$stockItems = [
    [
        'name' => 'Intel Core i5 Processor',
        'category' => 'Processor',
        'current' => 24,
        'threshold' => 10,
    ],
    [
        'name' => 'AMD Ryzen 7 Processor',
        'category' => 'Processor',
        'current' => 8,
        'threshold' => 12,
    ],
    [
        'name' => 'Nvidia RTX 3060',
        'category' => 'Graphics Card',
        'current' => 5,
        'threshold' => 5,
    ],
    [
        'name' => '16GB DDR4 RAM',
        'category' => 'RAM',
        'current' => 3,
        'threshold' => 8,
    ],
    [
        'name' => '1TB NVMe SSD',
        'category' => 'Storage',
        'current' => 14,
        'threshold' => 10,
    ],
    [
        'name' => '15.6\" IPS Display',
        'category' => 'Display',
        'current' => 2,
        'threshold' => 5,
    ],
];

$todaySales = 18; // example daily sales
$registeredFamilies = 132; // example registered families


