<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNA e-gallery</title>
    <link rel="icon" type="image/x-icon" href="https://tailwindcss.com/plus-assets/img/logos/favicon.svg">
    <meta name="description" content="A simple, beautiful, and responsive landing page template built with Tailwind CSS and Tailwind Elements.">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.4.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
</head>
<body>
    <section class=" h-auto w-full text-black" id="Gallery-section">
        <div class=" bg-linear-to-bl from-gray-900 to-fuchsia-900  "> 
            <div style="background-image: url('{{ asset('images/brushbg1.png') }}'); background-size: 900px; background-repeat: no-repeat; background-position: right;" class="px-6 lg:px-8">

                <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
                        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%-11rem)] aspect-1155/678 w-144.5 -translate-x-1/2 rotate-30 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-288.75">
                        </div>
                </div>
                

                <header class="fixed top-0 left-0 w-full shadow z-50 absolute inset-x-0 top-0 z-50">
                    <nav aria-label="Global" class=" flex items-center justify-between p-6 lg:px-8 max-w-7xl mx-auto flex items-center">
                        <div class="flex lg:flex-1">
                            <a href="#" class="-m-1.5 p-1.5">
                                <span class="sr-only">Society of Nigerian Artists</span>
                                <img src="{{ asset('images/snalogobw.png') }}" alt="" class="h-8 w-auto" />
                            </a>
                        </div>
                        <div class="flex lg:hidden">
                            <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-200">
                                <span class="sr-only">Open main menu</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                    <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                        <div class="hidden lg:flex lg:gap-x-12">
                            <a href="#highlights" class="text-sm/6 font-semibold text-gray-200 hover:text-cyan-300">Highlights</a>
                            <a href="#articles-section" class="text-sm/6 font-semibold text-gray-200 hover:text-cyan-300">Categories</a>
                            <a href="#" class="text-sm/6 font-semibold text-gray-200 hover:text-cyan-300 ">Artists</a>
                            <a href="/gallery" class="text-sm/6 font-semibold text-gray-100 hover:text-cyan-300">Go back</a>
                        </div>
                        <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                            <a href="#" class="text-sm/6 font-semibold text-gray-300">Contact us <span aria-hidden="true">&rarr;</span></a>
                        </div>
                    </nav>
                    <el-dialog>
                        <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
                            <div tabindex="0" class="fixed inset-0 focus:outline-none">
                                <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 opacity-75 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                                    <div class="flex items-center justify-between">
                                        <a href="#" class="-m-1.5 p-1.5">
                                            <span class="sr-only">Your Company</span>
                                            <img src="{{ asset('images/snalogobw.png') }}" alt="" class="h-8 w-auto" />
                                        </a>
                                        <button type="button" command="close" commandfor="mobile-menu" class="-m-2.5 rounded-md p-2.5 text-gray-200">
                                            <span class="sr-only">Close menu</span>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                        </div>
                                        <div class="mt-6 flow-root">
                                        <div class="-my-6 divide-y divide-white/10">
                                            <div class="space-y-2 py-6">
                                                <a href="#highlights" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Highlights</a>
                                                <a href="#articles-section" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Categories</a>
                                                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Artists</a>
                                                <a href="/#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-cyan-300 hover:bg-white/5">Home</a>
                                            </div>
                                            <div class="py-6">
                                                <a href="#" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Contact us</a>
                                            </div>
                                        </div>
                                    </div>
                                </el-dialog-panel>
                            </div>
                        </dialog>
                    </el-dialog>
                </header>
            </div>
        </div>
    </section>
    <section id="contact-us" >
        <div class="py-6 bg-linear-to-bl from-gray-900 to-cyan-950   ">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                    

                <div class="mx-auto max-w-2xl md:py-0 sm:py-48 lg:px-10">
                    <div class="text-center lg:text-left">
                        <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl px-6 py-6">Contact us</h1>
                        <hr class="lg:hidden sm:py:10 white" style="color:aliceblue;">
                        <p class="mt-8 text-lg font-medium text-pretty text-gray-300 sm:text-base text-xs">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Excepturi unde nobis non qui veritatis earum </p>
                        
                        
                    </div>
                </div>

                <div class="mt-10 flex items-center justify-left gap-x-6">
                        <a href="#" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">See more</a>
                        <a href="gallery" class="text-sm/6 font-semibold text-white">Check out our Gallery page <span aria-hidden="true">→</span></a>
                </div>
            </div>

            
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-xl mx-auto">
                        <div class="text-center mb-12">
                            <h2 class="text-4xl font-extrabold text-gray-100 sm:text-5xl">
                                Get In Touch
                            </h2>
                            <p class="mt-4 text-xl text-gray-100">
                                We'd love to hear from you. Send us a message!
                            </p>
                        </div>

                        <div class="bg-white p-8 sm:p-10 rounded-xl shadow-2xl">
                            <form action="/contact" method="POST" class="space-y-6">
                                
                                @csrf 
                                
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                    <input type="text" name="name" id="name" required
                                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                    <input type="email" name="email" id="email" required
                                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700">Your Message</label>
                                    <textarea name="message" id="message" rows="4" required
                                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>

                                <div>
                                    <button type="submit"
                                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

        </div>
    </section>



</body>
</html>
