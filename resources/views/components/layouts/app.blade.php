<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $title ?? 'نبض الحياة - The Vital Pulse' }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9f9f9;
        }
        h1, h2, h3, .brand-font {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-header {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                "on-secondary-fixed": "#002105",
                "on-primary-fixed": "#410003",
                "tertiary": "#4e5050",
                "error": "#ba1a1a",
                "tertiary-fixed-dim": "#c6c6c7",
                "primary-fixed": "#ffdad6",
                "on-primary-container": "#ffe0dd",
                "secondary": "#126d27",
                "on-primary": "#ffffff",
                "on-error-container": "#93000a",
                "surface-container-low": "#f3f3f3",
                "background": "#f9f9f9",
                "on-secondary-fixed-variant": "#005318",
                "on-secondary-container": "#19722b",
                "outline-variant": "#e4beba",
                "on-primary-fixed-variant": "#93000e",
                "on-tertiary": "#ffffff",
                "primary": "#a20513",
                "on-tertiary-container": "#e7e7e7",
                "inverse-surface": "#2f3131",
                "on-secondary": "#ffffff",
                "primary-container": "#c62828",
                "surface-bright": "#f9f9f9",
                "error-container": "#ffdad6",
                "on-error": "#ffffff",
                "surface-container-high": "#e8e8e8",
                "primary-fixed-dim": "#ffb4ac",
                "outline": "#8f706c",
                "secondary-container": "#9cf49c",
                "surface-dim": "#dadada",
                "on-tertiary-fixed-variant": "#454747",
                "on-surface-variant": "#5b403d",
                "tertiary-container": "#666868",
                "secondary-fixed-dim": "#83da85",
                "surface-container": "#eeeeee",
                "on-surface": "#1a1c1c",
                "tertiary-fixed": "#e2e2e2",
                "on-background": "#1a1c1c",
                "on-tertiary-fixed": "#1a1c1c",
                "surface-container-lowest": "#ffffff",
                "secondary-fixed": "#9ff79f",
                "inverse-primary": "#ffb4ac",
                "surface": "#f9f9f9",
                "surface-tint": "#b91d20",
                "surface-variant": "#e2e2e2",
                "surface-container-highest": "#e2e2e2",
                "inverse-on-surface": "#f1f1f1"
              },
              fontFamily: {
                "headline": ["Plus Jakarta Sans"],
                "body": ["Inter"],
                "label": ["Inter"]
              },
              borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
          },
        }
    </script>
    @livewireStyles
</head>
<body class="text-on-surface antialiased overflow-x-hidden pt-20 bg-surface min-h-screen flex flex-col">
    <x-navbar />
    <div class="flex-grow">
        {{ $slot }}
    </div>
    <x-footer />
    
    @livewireScripts
</body>
</html>
