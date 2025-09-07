<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <title>{{ $title ?? 'Page Title' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        <style>
            .fade-in {
                animation: fadeIn 0.3s ease-in-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            /* Hide scrollbar for Chrome, Safari and Opera */
            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }
            /* Hide scrollbar for IE, Edge and Firefox */
            .scrollbar-hide {
                -ms-overflow-style: none;  /* IE and Edge */
                scrollbar-width: none;  /* Firefox */
            }
        </style>
        <style>
            .hierarchy-visualization {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-wrap: wrap;
                gap: 10px;
                padding: 20px;
                margin-bottom: 10px;
                background: linear-gradient(to right, #f0f9ff, #e0f2fe);
                border-radius: 12px;
                min-height: 70px;
            }
            .hierarchy-item {
                padding: 8px 8px;
                background-color: #3b82f6;
                color: white;
                border-radius: 20px;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .hierarchy-arrow {
                color: #3b82f6;
                font-size: 1.2rem;
            }
            .accordion-content {
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }
            .accordion-active .accordion-content {
                max-height: 1000px;
            }
            .fade-in {
                animation: fadeIn 0.5s ease-in-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .form-placeholder {
                padding: 20px;
                background-color: #f9fafb;
                border-radius: 8px;
                border: 2px dashed #d1d5db;
            }
            .form-placeholder h4 {
                color: #3b82f6;
                margin-bottom: 10px;
            }
            .accordion-button {
                transition: background-color 0.3s ease;
            }
            .loading-spinner {
                display: inline-block;
                width: 1rem;
                height: 1rem;
                border: 2px solid rgba(255,255,255,0.3);
                border-radius: 50%;
                border-top-color: white;
                animation: spin 1s ease-in-out infinite;
                margin-right: 0.5rem;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        </style>
    </head>
    <body class="bg-[#ebebeb] flex overflow-y-hidden">
    @auth()
        <x-admin-layout>
            {{$slot}}
        </x-admin-layout>
    @endauth
    @guest()
        <x-guest-layout>
            {{$slot}}
        </x-guest-layout>
    @endguest

    <!-- Load Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script>
        if (document.readyState === 'complete') {
            initFlowbite();
        }
        else {
            document.addEventListener('DOMContentLoaded', initFlowbite);
        }
        const reinitFlowbite = () =>
        {
            try {
                initFlowbite();
                console.log('Flowbite reinitialized');
            } catch (e) {
                console.error('Flowbite init failed:', e);
            }
        };
        if (window.Livewire) {
            Livewire.hook('element.updated', reinitFlowbite);
        }
        document.addEventListener('turbo:render', reinitFlowbite);
        new MutationObserver((mutations) => {
            if (mutations.some(m => m.addedNodes.length)) {
                reinitFlowbite();
            }
        }).observe(document.body, { subtree: true, childList: true });
    </script>
    @livewireScripts
    </body>
</html>
