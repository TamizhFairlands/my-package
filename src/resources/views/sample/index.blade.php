<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <title>Welcome to Your Package</title>
    
    <!-- Custom Tailwind configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        laravel: {
                            light: '#ff2d20',
                            DEFAULT: '#f9322c',
                            dark: '#dc2626',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #c7d2fe;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a5b4fc;
        }
        
        /* Smooth transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-sans min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-laravel rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-800">Package<span class="text-laravel">Pro</span></span>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-600 hover:text-laravel transition-colors duration-200 font-medium">Documentation</a>
                    <a href="#" class="text-gray-600 hover:text-laravel transition-colors duration-200 font-medium">GitHub</a>
                    <a href="#" class="text-gray-600 hover:text-laravel transition-colors duration-200 font-medium">Support</a>
                    <button class="bg-laravel text-white px-5 py-2 rounded-lg hover:bg-laravel-dark transition-colors duration-200 font-medium">
                        Get Started
                    </button>
                </div>
                
                <!-- Mobile menu button -->
                <button class="md:hidden text-gray-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        
        <!-- Welcome Header -->
        <div class="text-center mb-12 pt-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-primary-100 to-primary-200 rounded-full mb-6">
                <i class="fas fa-gift text-primary-600 text-3xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Welcome to <span class="text-laravel">Your Package</span>, <span class="text-primary-600">Tamizh!</span>
            </h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                This is a sample Laravel package interface built with Tailwind CSS. Customize it to match your package's branding.
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid md:grid-cols-3 gap-8 mb-12">
            <!-- Feature 1 -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-bolt text-primary-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Easy Installation</h3>
                <p class="text-gray-600">
                    Install with Composer in seconds. Just run <code class="bg-gray-100 px-2 py-1 rounded text-sm font-mono">composer require your/package</code>
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-cogs text-green-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Fully Configurable</h3>
                <p class="text-gray-600">
                    Publish configuration files and customize every aspect of the package to fit your needs.
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Secure & Reliable</h3>
                <p class="text-gray-600">
                    Built with security best practices and thoroughly tested for production environments.
                </p>
            </div>
        </div>

        <!-- Quick Start Card -->
        <div class="bg-gradient-to-r from-primary-50 to-blue-50 rounded-2xl p-8 mb-12 border border-primary-100">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-rocket text-white"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Quick Start Guide</h2>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                        <span class="w-6 h-6 bg-primary-500 text-white rounded-full flex items-center justify-center text-sm mr-2">1</span>
                        Installation
                    </h3>
                    <div class="bg-gray-900 text-gray-100 p-4 rounded-lg font-mono text-sm overflow-x-auto">
                        composer require vendor/package-name
                    </div>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                        <span class="w-6 h-6 bg-primary-500 text-white rounded-full flex items-center justify-center text-sm mr-2">2</span>
                        Publish Assets
                    </h3>
                    <div class="bg-gray-900 text-gray-100 p-4 rounded-lg font-mono text-sm overflow-x-auto">
                        php artisan vendor:publish --tag=package-config
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-primary-200">
                <h3 class="font-semibold text-gray-800 mb-3">Next Steps</h3>
                <ul class="space-y-2">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <span class="text-gray-700">Review the configuration file at <code class="bg-gray-100 px-2 py-1 rounded text-sm">config/package.php</code></span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <span class="text-gray-700">Check out the comprehensive documentation</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <span class="text-gray-700">Explore the available API methods and examples</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Package Stats</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary-600 mb-2">v1.2.0</div>
                    <div class="text-gray-600">Current Version</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2">100%</div>
                    <div class="text-gray-600">Test Coverage</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-2">PHP 8.0+</div>
                    <div class="text-gray-600">Required Version</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-laravel mb-2">MIT</div>
                    <div class="text-gray-600">License</div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="text-center py-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Ready to Get Started?</h2>
            <p class="text-gray-600 mb-8 max-w-xl mx-auto">
                Join thousands of developers who are already using this package to enhance their Laravel applications.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button class="bg-laravel text-white px-8 py-3 rounded-lg hover:bg-laravel-dark transition-colors duration-200 font-semibold text-lg shadow-lg hover:shadow-xl">
                    <i class="fas fa-download mr-2"></i> Install Now
                </button>
                <button class="bg-white text-gray-800 border border-gray-300 px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 font-semibold text-lg">
                    <i class="fas fa-book mr-2"></i> View Documentation
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-laravel rounded-lg flex items-center justify-center">
                            <i class="fas fa-box text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-bold text-white">Package<span class="text-laravel">Pro</span></span>
                    </div>
                    <p class="text-gray-400">A sample Laravel package interface</p>
                </div>
                
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <i class="fab fa-github text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <i class="fab fa-discord text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <i class="fas fa-envelope text-xl"></i>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; 2023 Your Package Name. All rights reserved. This is a sample interface for demonstration purposes.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-6 right-6 w-12 h-12 bg-laravel text-white rounded-full shadow-lg hover:bg-laravel-dark transition-colors duration-200 hidden">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        // Back to top button functionality
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });
        
        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Simple mobile menu toggle
        document.querySelector('button.md\\:hidden').addEventListener('click', function() {
            alert('Mobile menu would open here. In a real implementation, you would toggle a menu.');
        });
    </script>
</body>
</html>