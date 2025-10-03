@extends('layouts.main')

@section('title', 'About Us - Your Fitness Partner')

@section('content')
<!-- Hero Section -->
<!-- Hero Section with Single Background Image -->
<div class="overflow-hidden relative bg-gray-900" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('{{ asset('images/about/pexels-leonardho-1552242.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 70vh; display: flex; align-items: center; padding: 6rem 0;">
    <div class="relative px-4 mx-auto w-full max-w-4xl sm:px-6 lg:px-8">
        <div class="space-y-6 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                Empowering Your Fitness Journey
            </h2>
            <p class="px-6 py-4 mx-auto text-xl font-medium leading-relaxed text-white rounded-lg backdrop-blur-sm bg-black/30">
                Your trusted partner for premium fitness equipment and expert guidance to help you achieve your health and wellness goals
            </p>
            <div class="flex flex-col gap-4 justify-center mt-8 sm:flex-row">
                <a href="#our-story" class="inline-flex justify-center items-center px-4 py-2 w-28 text-sm font-medium text-white rounded-md backdrop-blur-sm transition-all duration-200 bg-blue-600/90 hover:bg-blue-700/90">
                    Our Story
                    <svg class="ml-1.5 w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="{{ route('products') }}" class="inline-flex justify-center items-center px-4 py-2 w-28 text-sm font-medium text-white rounded-md backdrop-blur-sm transition-all duration-200 bg-white/10 hover:bg-white/20">
                    Shop Now
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Our Story -->
<div id="our-story" class="py-16 bg-white sm:py-24">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-16 lg:items-center">
            <div class="lg:col-span-1">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Our Story
                </h2>
                <p class="mt-4 text-lg text-gray-500">
                    Founded in 2023, we started with a simple mission: to make premium fitness equipment accessible to everyone. What began as a small showroom has grown into a trusted name in the fitness industry, serving thousands of satisfied customers nationwide.
                </p>
                <div class="mt-8">
                    <div class="flex items-start mt-6">
                        <div class="flex-shrink-0">
                            <div class="flex justify-center items-center w-12 h-12 text-blue-600 bg-blue-100 rounded-md">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Quality Assurance</h3>
                            <p class="mt-1 text-gray-500">All our products are thoroughly tested and certified for safety and durability.</p>
                        </div>
                    </div>
                    <div class="flex items-start mt-6">
                        <div class="flex-shrink-0">
                            <div class="flex justify-center items-center w-12 h-12 text-blue-600 bg-blue-100 rounded-md">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Fast Shipping</h3>
                            <p class="mt-1 text-gray-500">Get your equipment delivered quickly with our reliable shipping partners.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-12 lg:mt-0">
                
            </div>
        </div>
    </div>
</div>

<!-- Our Values -->
<div class="py-16 bg-gray-50 sm:py-24">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Our Core Values
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-gray-500">
                These principles guide everything we do at our company
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 mt-12 md:grid-cols-2 lg:grid-cols-3">
            <!-- Value 1 -->
            <div class="pt-6">
                <div class="flow-root px-6 pb-8 h-full bg-white rounded-lg shadow">
                    <div class="-mt-6">
                        <div class="inline-flex justify-center items-center p-3 bg-blue-500 rounded-md shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Quality First</h3>
                        <p class="mt-2 text-base text-gray-500">
                            We source only the highest quality equipment from trusted manufacturers to ensure your complete satisfaction.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Value 2 -->
            <div class="pt-6">
                <div class="flow-root px-6 pb-8 h-full bg-white rounded-lg shadow">
                    <div class="-mt-6">
                        <div class="inline-flex justify-center items-center p-3 bg-blue-500 rounded-md shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Customer Focus</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Your satisfaction is our top priority. Our team is dedicated to providing exceptional service at every step.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Value 3 -->
            <div class="pt-6">
                <div class="flow-root px-6 pb-8 h-full bg-white rounded-lg shadow">
                    <div class="-mt-6">
                        <div class="inline-flex justify-center items-center p-3 bg-blue-500 rounded-md shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Innovation</h3>
                        <p class="mt-2 text-base text-gray-500">
                            We stay ahead of the curve with the latest fitness technology and trends to bring you cutting-edge equipment.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="py-16 bg-white sm:py-24">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                What Our Customers Say
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-gray-500">
                Don't just take our word for it - hear from our satisfied customers
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 mt-16 md:grid-cols-2 lg:grid-cols-3">
            <!-- Testimonial 1 -->
            <div class="p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="w-12 h-12 rounded-full" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Sarah Johnson">
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">Sarah Johnson</h4>
                        <p class="text-sm text-gray-500">Fitness Enthusiast</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-600">
                    "The equipment I purchased has completely transformed my home workouts. The quality is outstanding and the delivery was super fast!"
                </p>
                <div class="flex mt-4">
                    {!! str_repeat('<svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>', 5) !!}
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="w-12 h-12 rounded-full" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Michael Chen">
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">Michael Chen</h4>
                        <p class="text-sm text-gray-500">Gym Owner</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-600">
                    "As a gym owner, I need reliable equipment that can handle heavy use. This company has been my go-to for years - their products never disappoint."
                </p>
                <div class="flex mt-4">
                    {!! str_repeat('<svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>', 5) !!}
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="p-6 bg-white rounded-lg border border-gray-200 shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="w-12 h-12 rounded-full" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Emily Rodriguez">
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">Emily Rodriguez</h4>
                        <p class="text-sm text-gray-500">Personal Trainer</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-600">
                    "I recommend this company to all my clients looking for home equipment. The quality and customer service are unmatched in the industry."
                </p>
                <div class="flex mt-4">
                    {!! str_repeat('<svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>', 5) !!}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-blue-700">
    <div class="px-4 py-16 mx-auto max-w-7xl sm:py-20 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                <span class="block">Ready to start your fitness journey?</span>
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-xl text-blue-100">
                Join thousands of satisfied customers who trust us for their fitness equipment needs.
            </p>
            <div class="flex flex-col justify-center mt-8 space-y-4 sm:flex-row sm:space-y-0 sm:space-x-4">
                <a href="{{ route('products') }}" class="inline-flex justify-center items-center px-8 py-3 text-base font-medium text-blue-700 bg-white rounded-md border border-transparent hover:bg-blue-50 md:py-4 md:text-lg md:px-10">
                    Shop Now
                </a>
                <a href="#" class="inline-flex justify-center items-center px-8 py-3 text-base font-medium text-white bg-blue-800 rounded-md border border-transparent hover:bg-blue-900 md:py-4 md:text-lg md:px-10">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Our Story -->
<div id="our-story" class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base font-semibold tracking-wide text-blue-600 uppercase">Our Story</h2>
            <p class="mt-2 text-3xl font-extrabold tracking-tight leading-8 text-gray-900 sm:text-4xl">
                A better way to achieve your fitness goals
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Founded in 2023, our mission is to provide high-quality gym equipment that helps individuals and fitness centers achieve their fitness goals. We believe that everyone deserves access to premium fitness equipment at affordable prices.
            </p>
        </div>
    </div>
</div>

<!-- Team Section -->
<div class="py-12 bg-gray-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Our Team</h2>
            <p class="mt-4 text-xl text-gray-500">Meet the people behind our success</p>
        </div>

        <div class="grid gap-8 mt-12 md:grid-cols-3">
            <!-- Team Member 1 -->
            <div class="pt-6">
                <div class="flow-root px-6 pb-8 bg-white rounded-lg">
                    <div class="-mt-6">
                        <div class="flex justify-center items-center">
                            <span class="inline-flex justify-center items-center w-20 h-20 bg-blue-500 rounded-full">
                                <span class="text-xl font-medium leading-none text-white">JD</span>
                            </span>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-center text-gray-900">John Doe</h3>
                        <p class="mt-1 text-base text-center text-gray-500">CEO & Founder</p>
                        <p class="mt-3 text-base text-center text-gray-500">
                            Fitness enthusiast with over 15 years of experience in the industry.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="pt-6">
                <div class="flow-root px-6 pb-8 bg-white rounded-lg">
                    <div class="-mt-6">
                        <div class="flex justify-center items-center">
                            <span class="inline-flex justify-center items-center w-20 h-20 bg-blue-500 rounded-full">
                                <span class="text-xl font-medium leading-none text-white">AS</span>
                            </span>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-center text-gray-900">Alex Smith</h3>
                        <p class="mt-1 text-base text-center text-gray-500">Head of Sales</p>
                        <p class="mt-3 text-base text-center text-gray-500">
                            Helping customers find the perfect equipment for their needs.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="pt-6">
                <div class="flow-root px-6 pb-8 bg-white rounded-lg">
                    <div class="-mt-6">
                        <div class="flex justify-center items-center">
                            <span class="inline-flex justify-center items-center w-20 h-20 bg-blue-500 rounded-full">
                                <span class="text-xl font-medium leading-none text-white">MJ</span>
                            </span>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-center text-gray-900">Maria Johnson</h3>
                        <p class="mt-1 text-base text-center text-gray-500">Customer Support</p>
                        <p class="mt-3 text-base text-center text-gray-500">
                            Dedicated to providing exceptional customer service.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">What Our Customers Say</h2>
        </div>

        <div class="grid gap-8 mt-12 md:grid-cols-3">
            <!-- Testimonial 1 -->
            <div class="p-6 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex justify-center items-center w-12 h-12 text-blue-500 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">Sarah Wilson</h4>
                        <p class="text-gray-500">Gym Owner</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-600">"The equipment we purchased has transformed our gym. Our members love the quality and durability of the products."</p>
            </div>

            <!-- Testimonial 2 -->
            <div class="p-6 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex justify-center items-center w-12 h-12 text-blue-500 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">Michael Brown</h4>
                        <p class="text-gray-500">Fitness Trainer</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-600">"I've been recommending this store to all my clients. The equipment is top-notch and the customer service is exceptional."</p>
            </div>

            <!-- Testimonial 3 -->
            <div class="p-6 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex justify-center items-center w-12 h-12 text-blue-500 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-gray-900">Emily Davis</h4>
                        <p class="text-gray-500">Home Gym Enthusiast</p>
                    </div>
                </div>
                <p class="mt-4 text-gray-600">"Setting up my home gym was so easy with their help. The equipment is perfect for my needs and the delivery was super fast!"</p>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="bg-blue-700">
    <div class="px-4 py-16 mx-auto max-w-2xl text-center sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            <span class="block">Ready to start your fitness journey?</span>
        </h2>
        <a href="{{ route('products') }}" class="inline-flex justify-center items-center px-5 py-3 mt-8 w-full text-base font-medium text-blue-600 bg-white rounded-md border border-transparent hover:bg-blue-50 sm:w-auto">
            Shop Now
        </a>
    </div>
</div>
@endsection
