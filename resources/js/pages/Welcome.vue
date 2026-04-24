<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { register, login } from '@/routes';
import { computed, ref, onMounted, onUnmounted } from 'vue';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);

// Parallax scroll state
const scrollY = ref(0);

// Barbershop data
const barbershop = {
    name: 'KANTO KARTELL',
    tagline: 'Premium Barbering Experience',
    description: 'Experience the art of classic barbering with modern techniques. Our skilled barbers deliver exceptional haircuts, fades, and grooming services in a welcoming atmosphere.',
    shortDescription: 'Providing premium barbering services with professional expertise and attention to detail since 2020.',
};

// Services data
const services = [
    {
        id: 1,
        name: 'Classic Haircut',
        description: 'Professional haircut with precision styling',
        price: '₱130',
    },
    {
        id: 2,
        name: 'Fade Cut',
        description: 'Modern fade with clean lines and detail work',
        price: '₱130',
    },
    {
        id: 3,
        name: 'Beard Trim & Shape',
        description: 'Expert beard grooming and shaping',
        price: '₱130',
    },
    {
        id: 4,
        name: 'Hot Towel Shave',
        description: 'Luxurious shave with hot towel treatment',
        price: '₱130',
    },
    {
        id: 5,
        name: 'Hair Treatment',
        description: 'Premium conditioning and styling treatment',
        price: '₱130',
    },
    {
        id: 6,
        name: 'Full Grooming Package',
        description: 'Haircut, beard trim, and hot towel shave',
        price: '₱130',
    },
];

// Contact data
const contact = {
    phone: '+1 (555) 123-4567',
    phoneLink: '+15551234567',
    email: 'coco@example.com',
    address: 'Blk 33 Lot 79, Model Community, Porac, Pampanga, Philippines',
    addressLink: 'https://www.google.com/maps/place/Kanto+Kartell/@15.0461682,120.5263281,18z/data=!4m10!1m2!2m1!1sBLK+33+LOT+79+MODEL+COMMUNITY,+PIO,+PORAC,+PAMPANGA!3m6!1s0x33968b0010293553:0xd4286b6ba592dae7!8m2!3d15.046198!4d120.5277285!15sCjNCTEsgMzMgTE9UIDc5IE1PREVMIENPTU1VTklUWSwgUElPLCBQT1JBQywgUEFNUEFOR0GSAQtiYXJiZXJfc2hvcOABAA!16s%2Fg%2F11wh27h545?entry=ttu&g_ep=EgoyMDI2MDQxNS4wIKXMDSoASAFQAw%3D%3D',
    hours: 'Monday - Friday: 10:00 AM - 6:00 PM | Sunday: 9:00 AM - 7:00 PM | Tuesday: Closed',
};

const socialMedia = [
    {
        name: 'Instagram',
        icon: '📷',
        url: 'https://instagram.com',
    },
    {
        name: 'Facebook',
        icon: '👍',
        url: 'https://facebook.com',
    },
    {
        name: 'Twitter',
        icon: '𝕏',
        url: 'https://twitter.com',
    },
];

// Handle scroll for parallax effect
const handleScroll = () => {
    scrollY.value = window.scrollY;
};

// Compute parallax transform
const parallaxTransform = computed(() => {
    const offset = scrollY.value * 0.5;
    return `translateY(${offset}px)`;
});

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <Head title="KANTO KARTELL - Premium Barbershop">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" />
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet" />
    </Head>

    <!-- Navigation Header -->
    <header class="fixed top-0 w-full bg-black/98 backdrop-blur-sm shadow-lg z-50 border-b-2 border-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="/image/logo-image.jpg" alt="Kanto Kartell Logo" class="w-16 h-16" />
                <h1 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.3rem; font-weight: 900; letter-spacing: 0.1em; color: white; text-shadow: 3px 3px 0px rgba(0,0,0,0.7);">{{ barbershop.name }}</h1>
            </div>
            <nav class="flex items-center gap-6">
                <a href="#services" class="text-sm font-bold text-white hover:text-gray-200 transition">
                    Services
                </a>
                <a href="#contact" class="text-sm font-bold text-white hover:text-gray-200 transition">
                    Contact
                </a>
                <Link
                    :href="login()"
                    class="inline-block rounded-lg bg-gray-700 px-4 py-2 text-sm font-bold text-white hover:bg-gray-600 transition border border-gray-500"
                >
                    Log In
                </Link>
            </nav>
        </div>
    </header>

    <!-- Hero Section with Parallax -->
    <section class="relative w-full h-screen overflow-hidden pt-16">
        <!-- Parallax Background - Barbershop Storefront -->
        <div
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            :style="{ transform: parallaxTransform, backgroundImage: 'url(/image/bg-image.jpg)' }"
        >
        </div>

        <!-- Black Overlay for Contrast (20% opacity only) -->
        <div class="absolute inset-0 bg-black/20"></div>

        <!-- Hero Content -->
        <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-4 sm:px-6 lg:px-8">
            <!-- KANTO KARTELL Logo / Barber Pole -->
            <div class="mb-8 flex items-center justify-center">
                <svg class="w-24 h-32 drop-shadow-2xl" viewBox="0 0 100 150" xmlns="http://www.w3.org/2000/svg">
                    <!-- Barber Pole -->
                    <defs>
                        <pattern id="stripes" x="0" y="0" width="20" height="150" patternUnits="userSpaceOnUse">
                            <rect x="0" y="0" width="10" height="150" fill="white"/>
                            <rect x="10" y="0" width="10" height="150" fill="#1a1a1a"/>
                        </pattern>
                    </defs>
                    <!-- Pole -->
                    <rect x="25" y="30" width="50" height="100" fill="url(#stripes)" stroke="white" stroke-width="2"/>
                    <!-- Top Circle -->
                    <circle cx="50" cy="25" r="18" fill="white" stroke="white" stroke-width="2"/>
                    <!-- Bottom Circle -->
                    <circle cx="50" cy="135" r="12" fill="white" stroke="white" stroke-width="2"/>
                    <!-- Shine Effect -->
                    <ellipse cx="45" cy="20" rx="6" ry="8" fill="rgba(255,255,255,0.4)"/>
                </svg>
            </div>

            <h2 class="mb-4" style="font-family: 'Bebas Neue', sans-serif; font-size: clamp(2.5rem, 10vw, 7rem); font-weight: 900; letter-spacing: 0.15em; color: white; text-shadow: 6px 6px 0px rgba(0,0,0,0.6), 12px 12px 0px rgba(0,0,0,0.4), 18px 18px 30px rgba(0,0,0,0.8);">{{ barbershop.name }}</h2>
            <p class="text-xl sm:text-2xl text-white mb-8 drop-shadow-lg font-bold tracking-wider">
                {{ barbershop.tagline }}
            </p>
            <Link
                v-if="canRegister"
                :href="register()"
                class="inline-block rounded-lg bg-blue-600 px-8 py-3 text-lg font-semibold text-white hover:bg-blue-700 shadow-xl transition transform hover:scale-105"
            >
                Get Started
            </Link>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce z-10">
            <div class="text-white text-2xl">↓↓↓↓</div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-16 sm:py-20 lg:py-28 px-4 sm:px-6 lg:px-8 bg-gray-900 dark:bg-black border-b-4 border-white">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; font-weight: 900; letter-spacing: 0.08em; color: white; text-shadow: 3px 3px 0px rgba(0,0,0,0.5);" class="mb-4">
                    About KANTO KARTELL
                </h3>
                <div class="h-1 w-20 bg-blue-600 mx-auto rounded-full"></div>
            </div>
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div class="bg-gradient-to-br from-slate-100 to-slate-50 dark:from-slate-800 dark:to-slate-700 rounded-lg p-8 h-64 flex items-center justify-center">
                    <img src="/image/logo-image.jpg" alt="KANTO KARTELL Logo" class="max-h-full max-w-full">
                </div>
                <div>
                    <p class="text-lg text-gray-300 font-semibold mb-4 leading-relaxed">
                        {{ barbershop.description }}
                    </p>
                    <p class="text-lg text-gray-300 font-semibold mb-6 leading-relaxed">
                        {{ barbershop.shortDescription }}
                    </p>
                    <div class="flex gap-4">
                        <div class="bg-white rounded-lg p-4 border-2 border-gray-300">
                            <div class="text-3xl font-black text-black">2+</div>
                            <div class="text-sm text-gray-700 font-bold">Expert Barbers</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border-2 border-gray-300">
                            <div class="text-3xl font-black text-black">2+</div>
                            <div class="text-sm text-gray-700 font-bold">Services Offered</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 sm:py-20 lg:py-28 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-100 border-b-4 border-black">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; font-weight: 900; letter-spacing: 0.08em; color: black; text-shadow: 2px 2px 0px rgba(255,255,255,0.5);" class="mb-4">
                    Our Services
                </h3>
                <p class="text-lg text-gray-700 font-semibold mb-6">
                    Premium grooming services delivered with expertise
                </p>
                <div class="h-1 w-20 bg-black mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="service in services"
                    :key="service.id"
                    class="bg-gray-100 rounded-lg shadow-md hover:shadow-xl hover:-translate-y-1 transition p-6 border-2 border-gray-300"
                >
                    <h4 class="text-xl font-black text-black mb-2">
                        {{ service.name }}
                    </h4>
                    <p class="text-gray-700 font-semibold mb-4">
                        {{ service.description }}
                    </p>
                    <div class="text-2xl font-black text-black">
                        {{ service.price }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 sm:py-20 lg:py-28 px-4 sm:px-6 lg:px-8 bg-gray-900 dark:bg-black border-b-4 border-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; font-weight: 900; letter-spacing: 0.08em; color: white; text-shadow: 3px 3px 0px rgba(0,0,0,0.5);" class="mb-4">
                    Get In Touch
                </h3>
                <div class="h-1 w-20 bg-white mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Contact Information -->
                <div>
                    <h4 class="text-2xl font-black text-white mb-6">Contact Information</h4>

                    <!-- Phone -->
                    <div class="mb-6">
                        <p class="text-sm font-bold text-gray-300 mb-2 uppercase">PHONE</p>
                        <a
                            :href="`tel:${contact.phoneLink}`"
                            class="text-lg text-white font-bold hover:text-gray-200"
                        >
                            {{ contact.phone }}
                        </a>
                    </div>

                    <!-- Email -->
                    <div class="mb-6">
                        <p class="text-sm font-bold text-gray-300 mb-2 uppercase">EMAIL</p>
                        <a
                            :href="`mailto:${contact.email}`"
                            class="text-lg text-white font-bold hover:text-gray-200"
                        >
                            {{ contact.email }}
                        </a>
                    </div>

                    <!-- Address -->
                    <div class="mb-6">
                        <p class="text-sm font-bold text-gray-300 mb-2 uppercase">ADDRESS</p>
                        <a
                            :href="contact.addressLink"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-lg text-white font-bold hover:text-gray-200"
                        >
                            {{ contact.address }}
                        </a>
                    </div>

                    <!-- Hours -->
                    <div class="mb-6">
                        <p class="text-sm font-bold text-gray-300 mb-2 uppercase">BUSINESS HOURS</p>
                        <p class="text-gray-300 font-semibold">
                            {{ contact.hours }}
                        </p>
                    </div>

                    <!-- Social Media -->
                    <div>
                        <p class="text-sm font-bold text-gray-300 mb-4 uppercase">FOLLOW US</p>
                        <div class="flex gap-4">
                            <a
                                v-for="social in socialMedia"
                                :key="social.name"
                                :href="social.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                :title="social.name"
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-2xl hover:bg-gray-200 transition border-2 border-gray-400"
                            >
                                {{ social.icon }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Embed -->
                <div>
                    <div class="rounded-lg overflow-hidden shadow-lg h-96">
                        <iframe
                            src="https://maps.google.com/maps?q=15.046198,120.5277285&hl=en&z=18&amp;output=embed"
                            width="100%"
                            height="100%"
                            style="border: 0"
                            allowFullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 sm:py-20 lg:py-28 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-gray-200 to-gray-100">
        <div class="max-w-4xl mx-auto text-center">
            <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 2rem; font-weight: 900; letter-spacing: 0.08em; color: black; text-shadow: 2px 2px 0px rgba(255,255,255,0.5);" class="mb-4">
                Ready to Experience Premium Barbering?
            </h3>
            <p class="text-lg text-gray-800 mb-8 font-bold">
                Book your appointment today and discover the difference professional care makes.
            </p>
            <Link
                v-if="canRegister"
                :href="register()"
                class="inline-block rounded-lg bg-black px-8 py-3 text-lg font-bold text-white hover:bg-gray-800 shadow-lg transition transform hover:scale-105 border-2 border-gray-600"
            >
                Book Now
            </Link>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black border-t-4 border-white text-white py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto text-center">
            <p class="text-gray-100 font-bold">
                &copy; 2024 {{ barbershop.name }}. EST 2024. All rights reserved.
            </p>
        </div>
    </footer>
</template>
