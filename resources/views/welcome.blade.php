<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNA</title>
    <link rel="icon" type="image/x-icon" href="https://tailwindcss.com/plus-assets/img/logos/favicon.svg">
    <meta name="description" content="A simple, beautiful, and responsive landing page template built with Tailwind CSS and Tailwind Elements.">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.4.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
</head>
<body>
    <section class="h-auto w-full" id="top-section">
            <!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
        <div class="bg-purple-950">
            <div style="background-image: url('{{ asset('images/snalogoTSP3.png') }}'); background-size: 900px; background-repeat: no-repeat; background-position: right;" class="px-6 lg:px-8">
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
                            <a href="#" class="text-sm/6 font-semibold text-gray-300 hover:text-cyan-300 ">Home</a>
                            <a href="#about-us-section" class="text-sm/6 font-semibold text-gray-300 hover:text-cyan-300">About us</a>
                            <a href="#Gallery-section" class="text-sm/6 font-semibold text-pink-400 hover:text-cyan-300">Gallery</a>
                            <a href="#articles-section" class="text-sm/6 font-semibold text-gray-300 hover:text-cyan-300">News/Articles</a>
                            
                            
                        </div>
                        <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                            <a href="#contact-us" class="text-sm/6 font-semibold text-gray-300 hover:text-cyan-300">Contact us <span aria-hidden="true">&rarr;</span></a>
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
                                                <a href="#about-us-section" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">About us</a>
                                                <a href="#articles-section" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">News/Articles</a>
                                                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Marketplace</a>
                                                <a href="#Gallery-section" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Gallery</a>
                                            </div>
                                            <div class="py-6">
                                                <a href="#contact-us" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Contact us</a>
                                            </div>
                                        </div>
                                    </div>
                                </el-dialog-panel>
                            </div>
                        </dialog>
                    </el-dialog>
                </header>

                <div class=" flex flex-col md:flex-row items-center md:items-start gap-8 py-10">
                    <!-- Text section -->    
                    <div class="relative isolate px-6 pt-14 lg:px-8">
                        <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
                            <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%-11rem)] aspect-1155/678 w-144.5 -translate-x-1/2 rotate-30 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-288.75"></div>
                        </div>
                        <div class="mx-auto max-w-2xl md:py-0  sm:py-48 lg:py-56 lg:px-10 lg:pl-25">
                            <div class="hidden sm:mb-8 sm:flex sm:justify-left">
                                <div class="relative rounded-full px-3 py-1 text-sm/6 text-gray-400 ring-1 ring-white/10 hover:ring-white/20">
                                Announcing our next round of funding. <a href="#" class="font-semibold text-indigo-400"><span aria-hidden="true" class="absolute inset-0"></span>Read more <span aria-hidden="true">&rarr;</span></a>
                                </div>
                            </div>
                            <div class="text-center lg:text-left">
                                <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl">The society of Nigerian Artists</h1>
                                <p class="mt-8 text-lg font-medium text-pretty text-gray-400 sm:text-xl/8">Plateau State Chapter.</p>
                                <div class="mt-10 flex items-center justify-left gap-x-6">
                                <a href="#contact-us" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Get in touch</a>
                                <a href="#contact-us" class="text-sm/6 font-semibold text-white">Learn more <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </div>
                        <div aria-hidden="true" class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]">
                        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%+3rem)] aspect-1155/678 w-144.5 -translate-x-1/2 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%+36rem)] sm:w-288.75"></div>
                        </div>
                    </div>
                    <!-- Image section -->
                    <!--
                    <div class="md:w-1/2 flex justify-center items-center md:justify-end">
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:gap-6">
                            <div class="mx-auto max-w-2xl lg:py-32 lg:py-56">
                            <img src="{{ asset('images/images.jpg') }}" alt="Image 1" class="h-32 w-32 rounded-lg object-cover sm:h-48 sm:w-48 lg:h-56 lg:w-56" />
                            <img src="{{ asset('images/images.jpg') }}" alt="Image 1" class="h-32 w-32 rounded-lg object-cover sm:h-48 sm:w-48 lg:h-56 lg:w-56" />
                            </div>
                        </div>
                        <div class="flex items-center justify-center">
                        <p class="text-gray-700">Some content here...</p>
                        </div>
                    </div>-->

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 lg:gap-6  py-10 lg:py-32 sm:py-5 lg:py-30">
                        <!-- First column with stacked images -->
                        <div class="flex flex-col items-center space-y-6">
                            <img src="{{ asset('images/images.jpg') }}" 
                                alt="Image 1" 
                                class=" w-32 rounded-lg object-cover sm:h-48 sm:w-48  lg:w-60 lg:h-auto" />
                            <img src="{{ asset('images/images.jpg') }}" 
                                alt="Image 2" 
                                class="h-32 w-32 rounded-lg object-cover sm:h-48 sm:w-48 lg:h-56" />
                        </div>

                        <!-- Second column (optional) -->
                        <div class="flex items-center justify-center">
                            <img src="{{ asset('images/famous-painters.jpg') }}" 
                                alt="Image 2" 
                                class="h-32 w-32 rounded-lg object-cover sm:h-48 sm:w-48 lg:h-56 lg:w-56" />
                            <!--<p class="text-gray-700">See more...</p> -->
                        </div>
                    </div>
                </div>
                

            </div>
        </div>

    </section>

    <section class="h-auto w-full text-black" id="about-us-section"> <!--bg-gray-900-->
        <div class="bg-[url('/images/hero-bg.jpg')] bg-cover bg-center">
            <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
                    <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%-11rem)] aspect-1155/678 w-144.5 -translate-x-1/2 rotate-30 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-288.75">
                    </div>
            </div>
            
        
            <div class=" bg-linear-to-bl from-fuchsia-900 to-gray-900 ">
            
                <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                
                    <div class="mx-auto max-w-2xl md:py-0 sm:py-48 lg:px-10">
                        <div class="text-center lg:text-left">
                            <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl">About us</h1>
                            <p class="mt-8 text-lg font-medium text-pretty text-gray-400 sm:text-base text-xs">The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                            <div class="mt-10 flex items-center justify-left gap-x-6">
                                <a href="#" class="rounded-md bg-cyan-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Contact us</a>
                                <a href="#" class="text-sm/6 font-semibold text-white">contact us <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </div> 
            
                    <div>
                        <img src="{{ asset('images/cropped.jpg') }}" alt="Hero Image" class="h-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                    </div>

                    <div aria-hidden="true" class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]">
                        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%+3rem)] aspect-1155/678 w-144.5 -translate-x-1/2 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%+36rem)] sm:w-288.75">
                        </div>
                    </div>
                </div>
                
            
            
                
                    
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                        <div>
                            
                            
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                <strong class="mt-8 font-medium text-pretty text-white sm:text-base text-sm ">our members</strong><br>
                                    
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis nam perspiciatis ipsa, esse consequatur, architecto ipsam quas magnam laborum cumque, deleniti corporis dolorem sapiente dignissimos ab animi ullam vitae aliquam!
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis adipisci, eligendi vel expedita aliquam alias nam laborum, eaque culpa a officia earum praesentium animi quam, quidem consequatur impedit esse cupiditate!
                                </p>



                                        
                                    <div class=" relative w-80 lg:w-120 md:w-120 max-h-auto overflow-hidden rounded-lg shadow-lg bg-white/10 backdrop-blur-sm sm:w-80 ">
                                        <!--  Carousel Items -->
                                        <div id="carousel" class="flex transition-transform duration-500 ease-in-out ">
                                            <div class="w-full   gap-2 flex-shrink-0 object-cover">
                                                <img src="{{ asset('images/members/dummymem2.jpg') }}" class="max-h-60  p-4" alt="Slide 1">
                                                <p class="text-gray-200 font-medium text-sm text-pretty sm:text-base py-6 lg:py-auto px-3" >  Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quibusdam enim aspernatur nihil nemo molestiae nesciunt? Illum minima perspiciatis, fuga quos quidem, unde, facere quod exercitationem repudiandae quam neque earum itaque. <br> <strong class="text-cyan-500">John brew brack</strong> </p>
                                            </div>
                                            <div class="w-full lg:flex  gap-2 flex-shrink-0 object-cover ">
                                                <img src="{{ asset('images/members/dummymem1.avif') }}" class="max-h-60 p-4" alt="Slide 4">
                                                <p class="text-gray-200 font-medium text-sm text-pretty sm:text-base py-6 lg:py-auto px-3 " > <strong class="text-cyan-200">John brew brack</strong> <br>  Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eligendi quaerat quos, officia reprehenderit iste ipsa quod, illum dolorem at veniam laboriosam eius iure aspernatur beatae eum sed tempore voluptate! Modi. </p>
                                            </div>
                                            <div class="w-full lg:flex gap-2 flex-shrink-0 object-cover ">
                                                <img src="{{ asset('images/members/dummymem3.jpg') }}" class="max-h-60 p-4" alt="Slide 3">
                                                <p class="text-gray-200 font-medium text-sm text-pretty sm:text-base py-6 lg:py-auto px-3" > <strong class="text-cyan-200">John brew brack</strong> <br>  Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo blanditiis quaerat minima molestiae harum, possimus delectus odit quia optio tenetur totam vitae beatae. Vero laudantium, odit incidunt laborum cumque non. </p>
                                            </div>
                                            <div class="w-full lg:flex gap-2 flex-shrink-0 object-cover ">
                                                <img src="{{ asset('images/members/dummymem4.jpg') }}" class="max-h-60 p-4" alt="Slide 2">
                                                <p class="text-gray-200 font-medium text-sm text-pretty sm:text-base py-6 lg:py-auto px-3" > <strong class="text-cyan-200">John brew brack</strong> <br>  Lorem ipsum dolor sit amet consectetur, adipisicing elit. Voluptate inventore sint iusto et eveniet recusandae sed labore vitae accusantium, vel vero officiis sit quisquam quis saepe quaerat velit odio deserunt!</p>
                                            </div>
                                            <div class="w-full  gap-2 flex-shrink-0 object-cover ">
                                                <img src="{{ asset('images/members/dummymem5.jpg') }}" class="max-h-60 p-4" alt="Slide 5">
                                                <p class="text-gray-200 font-medium text-sm text-pretty sm:text-base py-6 lg:py-auto px-3" > <strong class="text-cyan-200">John brew brack</strong> <br>  Lorem ipsum dolor sit amet consectetur adipisicing elit. Eveniet, aperiam quaerat non, nulla ratione sequi molestiae fuga esse omnis fugiat nobis? Autem ipsam voluptate odio natus. Eius laborum adipisci perferendis! </p>
                                            </div>
                                           
                                        </div>
                                            <!-- Controls -->
                                        <button id="prev" class="absolute top-1/2 left-3 -translate-y-1/2 bg-gray-800/50 text-white p-2 rounded-full hover:bg-gray-800">
                                            &#10094;
                                        </button>
                                        <button id="next" class="absolute top-1/2 right-3 -translate-y-1/2 bg-gray-800/50 text-white p-2 rounded-full hover:bg-gray-800">
                                            &#10095;
                                        </button>
  
                                    </div>
                                



                            
                            
                            <hr class="my-4 border-gray-300 py-0.5">
                            <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis nam perspiciatis ipsa, esse consequatur, architecto ipsam quas magnam laborum cumque, deleniti corporis dolorem sapiente dignissimos ab animi ullam vitae aliquam!
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis adipisci, eligendi vel expedita aliquam alias nam laborum, eaque culpa a officia earum praesentium animi quam, quidem consequatur impedit esse cupiditate!
                            </p>

                        </div>
                        <div>
                            <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                        
                        </div>
                    
                    </div>
                
            </div>
        </div> 
    </section>


    
    <section class=" h-auto w-full text-black" id="Gallery-section">
        <div > <!--bg-cyan-900/100 class=" bg-linear-to-bl from-fuchsia-900 to-gray-900  " -->
            <div style="background-image: url('{{ asset('images/brushbg1.png') }}'); background-size: 900px; background-repeat: no-repeat; background-position: right;" class="px-6 lg:px-8">
                <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
                        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%-11rem)] aspect-1155/678 w-144.5 -translate-x-1/2 rotate-30 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-288.75">
                        </div>
                </div>
                
            
                <div > <!--class="bg-cyan-950/100 "-->
                
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                    
                    

                        <div class="mx-auto max-w-2xl md:py-0 sm:py-48 lg:px-10">
                            <div class="text-center lg:text-left">
                                <h1 class="text-5xl font-semibold tracking-tight text-balance text-gray-700 sm:text-7xl px-6 py-6">Gallery</h1>
                                <hr class="lg:hidden sm:py:10 white" style="color:aliceblue;">
                                <p class="mt-8 text-lg font-medium text-pretty text-gray-700 sm:text-base text-xs">Some artworks by the members of the Society of Nigerian Artists (SNA), Plateau State Chapter.</p>
                                
                                
                            </div>
                        </div>

                        <div class="mt-10 flex items-center justify-left gap-x-6">
                                    <a href="#" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">See more</a>
                                    <a href="gallery" class="text-sm/6 font-semibold text-gray-700">Check out our Gallery page <span aria-hidden="true">→</span></a>
                        </div>
                    </div>

                    <!-- begining of flexbox -->
                    <div class="gallery-flexbox flex flex-row flex-nowrap overflow-x-auto px-6 shadow-lg ">
                        <div class="min-w-[300px] lg:w-150 bg-blue-500/10 backdrop-blur-sm p-4">
                                <img src="{{ asset('images/SO-135.webp') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-gray-700 justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-700">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-teal-500/10 backdrop-blur-sm p-4">
                                <img src="{{ asset('images/pexels-steve.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-gray-700 justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-700">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-gray-800">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-cyan-900/10 backdrop-blur-sm p-4">
                            <img src="{{ asset('images/SO-117.webp') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-gray-700 justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-700">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-blue-900/10 backdrop-blur-sm p-4">
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-gray-700 justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-700">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-blue-950/10 backdrop-blur-sm p-4">
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-gray-700 justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-700">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="min-w-[300px] lg:w-150 bg-blue-900/10 backdrop-blur-sm p-4">
                                <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-gray-700 justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-700">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                    </div>
                    <div><p class=" text-pretty text-red-300 px-10 text-center lg:hidden">swipe<br>→</p> </div>
                    <!--End of flexbox-->

                </div>
            </div>
        

        </div>



    </section>

    <section class="h-auto w-full" id="articles-section">
        <div>
            
                
                    
                <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
                        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%-11rem)] aspect-1155/678 w-144.5 -translate-x-1/2 rotate-30 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-288.75">
                        </div>
                </div>
                
            
                <div class=" bg-linear-to-bl from-gray-900 to-cyan-950  "> <!--bg-cyan-950 -->
                    <div style="background-image: url('{{ asset('images/brushbg2.png') }}'); background-size: 900px; background-repeat: no-repeat; background-position: left;" class="px-6 lg:px-8">
                
                        <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                        
                            <div> <!--
                                <img src="{{ asset('images/pexels-steve.jpg') }}" alt="Hero Image" class=" h-max-50 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                <p class="font-medium text-gray-300 text-sm">Artist: <i>John doe sir</i> </p> -->
                            </div>

                            <div class="mx-auto max-w-2xl md:py-0 sm:py-48 lg:px-10">
                                <div class="text-center lg:text-left">
                                    <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl">News and Articles</h1>
                                    <p class="mt-8 text-lg font-medium text-pretty text-gray-200 sm:text-base text-xs">The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                                    <div class="mt-10 flex items-center justify-left gap-x-6">
                                        <a href="#" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Get started</a>
                                        <a href="#" class="text-sm/6 font-semibold text-white">Read more <span aria-hidden="true">→</span></a>
                                    </div>
                                </div>
                            </div> 
                    
                            <div aria-hidden="true" class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]">
                                <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-[calc(50%+3rem)] aspect-1155/678 w-144.5 -translate-x-1/2 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%+36rem)] sm:w-288.75">
                                </div>
                            </div>
                        </div>
                    
                
                
                    
                        
                        <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                            <div>
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                    <strong class="mt-8 font-medium text-pretty text-white sm:text-base text-sm ">Article heading 1</strong> <i class="text-sm px-3">by Author Writer.phd</i> <br>
                                    The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.
                                    <a href="" id="" class="mt-8 font-medium text-pretty text-white sm:text-base text-sm">Read more</a>
                                </p>
                                    <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                    The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                                    <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                    The Society of Nigerian Artists (SNA), Plateau State Chapter was established in 1963 as a non-profit organization dedicated to promoting the visual arts in Nigeria. The chapter is part of the larger national organization, the Society of Nigerian Artists, which has chapters in various states across the country.</p>
                            </div>
                            <div>
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                <strong class="mt-8 font-medium text-pretty text-red-300 sm:text-base text-sm ">Announcments</strong><br>
                                    
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis nam perspiciatis ipsa, esse consequatur, architecto ipsam quas magnam laborum cumque, deleniti corporis dolorem sapiente dignissimos ab animi ullam vitae aliquam!
                                </p>
                                
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                <strong class=" text-white py-6 ">Important</strong><br>
                                
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ex totam optio veniam ipsa explicabo sunt repudiandae a odit id commodi eligendi sit vel fugit, reiciendis iste corporis quisquam quae et.
                                </p>
                                <hr class="my-4 border-gray-300 py-0.5">
                                <p class="mt-8 font-medium text-pretty text-gray-400 sm:text-base text-sm ">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis nam perspiciatis ipsa, esse consequatur, architecto ipsam quas magnam laborum cumque, deleniti corporis dolorem sapiente.
                                
                                </p>
                            </div>
                        
                        </div>
                    </div>
                    
                    
                <section id="contact-us" >
                    <div class="py-6" style="background:inherit; background-color: inherit;">
                        <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                                

                            <div class="mx-auto max-w-2xl md:py-0 sm:py-48 lg:px-10">
                                <div class="text-center lg:text-left">
                                    <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl px-6 py-6">Contact us</h1>
                                    <hr class="lg:hidden sm:py:10 white" style="color:aliceblue;">
                                    <p class="mt-8 text-lg font-medium text-pretty text-gray-300 sm:text-base text-xs">Some artworks by the members of the Society of Nigerian Artists (SNA), Plateau State Chapter.</p>
                                    
                                    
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


                </div>    
                
                
        </div> 

    </section>
    

    <script>
        const carousel = document.getElementById('carousel');
        const slides = carousel.children;
        const totalSlides = slides.length;
        let index = 0;

        function updateCarousel() {
            carousel.style.transform = carousel.style.transform = `translateX(-${index * 100}%)`;
        }

        document.getElementById('next').addEventListener('click', () => {
            index = (index + 1) % totalSlides;
            updateCarousel();
        });

        document.getElementById('prev').addEventListener('click', () => {
            index = (index - 1 + totalSlides) % totalSlides;
            updateCarousel();
        });

        setInterval(() => {
            index = (index + 1) % totalSlides;
            updateCarousel();
        }, 5000);
    </script>




    <footer>
            <div class="bg-gray-950 text-gray-300 px-20 py-6 text-pretty text-sm ">
                <div class="text-center"> <a href="#top-section" class="text-white text-bold" >Return to the top ↑</a> </div>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Labore odit deserunt dolorum non alias. Officiis in quae aperiam maxime hic voluptas quidem beatae quos. Quaerat tempora quam totam consectetur aspernatur.</p>
                <br>
                <p class="text-center italic">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsam doloribus, obcaecati inventore (c) 2025</p>
                
            </div>
    </footer>
    

</body>
</html>