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
                            <a href="/#" class="text-sm/6 font-semibold text-gray-100 hover:text-cyan-300">Go back</a>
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

            
                <div > <!--class="bg-cyan-950/100 "-->
                                 
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto" style="padding-top: 80px;">
                    
                    

                        <div class="mx-auto max-w-2xl md:py-0 sm:py-48 lg:px-10">
                            <div class="text-center lg:text-left">
                                <h1 class="text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl px-6">Our Gallery</h1>
                                
                              <div class="mt-10 flex items-center justify-left gap-x-6">
                                    <!--<a href="#" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">See more</a> -->
                                    <a href="/#" class="text-sm/6 font-semibold text-white"><span aria-hidden="true">←</span>Return to home page <span class="text-cyan-300"> click here </span> </a>
                        </div>  
                                
                            </div>
                        </div>

                        <p class="mt-8 text-lg font-medium text-pretty text-gray-400 sm:text-base text-xs">These artworks were created by the members of the Society of Nigerian Artists (SNA), Plateau State Chapter.</p>
                        
                    </div>

                    <section id="highlights" style="padding-top: 80px;">
                        <div class="text-center" > <h3 class="font-bold text-balance text-white/50 sm:text-2xl py-3 italic" >Highlights</h3> </div>
                    <!--begining of flex box-->

                    <!-- begining of flexbox -->
                    <div class="flex flex-row flex-nowrap overflow-x-auto px-6 shadow-lg ">
                        <div class="min-w-[300px] lg:w-150 bg-blue-500/10 backdrop-blur-sm p-4">
                                <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-teal-500/10 backdrop-blur-sm p-4">
                                <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-cyan-900/10 backdrop-blur-sm p-4">
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-blue-900/10 backdrop-blur-sm p-4">
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <div class="min-w-[300px] lg:w-150 bg-blue-950/10 backdrop-blur-sm p-4">
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="min-w-[300px] lg:w-150 bg-blue-900/10 backdrop-blur-sm p-4">
                                <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-60 object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10 w-auto lg:w-auto" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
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




                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">

                        <div  class="flex gap-6" id="breakpoint">
                            <div class="lg:mx-auto backdrop-blur-sm shadow-lg lg:w-70 " id="artwork-card"> 
                                <a href="images/SO-117.webp"> <img src="{{ asset('images/SO-117.webp') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" /> </a>
                                <div class="mt-4 text-white justify-center lg:text-center text-center">
                                    <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                        <div>
                                            <h3 class="text-lg font-semibold">Starry Night</h3>
                                            <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                        </div>

                                        <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                            <p class="text-sm/6">Oil on Canvas</p>
                                            <p class="text-sm/6">som som </p>
                                            <button type="button" command="show-modal" commandfor="art1-artistname" class="rounded-md bg-indigo-500  px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <el-dialog> <!-- Dialog box -->
                                <dialog id="art1-artistname" class="backdrop:bg-transparent">
                                    <div tabindex="0" class="fixed inset-0 focus:outline-none">
                                        <el-dialog-panel class="el-dialog-body fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900/80  p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                                            <button type="button" command="close" commandfor="art1-artistname" class="-m-2.5 rounded-md p-2.5 text-gray-200">
                                            <span class="sr-only">Close menu</span>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                            <img src="{{ asset('images/SO-117.webp') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                            

                                            <div> 
                                                <h3 class="text-lg text-white text-center font-semibold py-6">Art Title</h3>
                                                <p class="text-sm/6 text-center text-white">by <strong> Vincent Van Goh </strong> </p>
                                                <div class="bg-white/10 backdrop-blur-sm rounded-lg">  <p class="justify-center lg:text-left text-center text-pretty text-gray-300 p-3" > <strong>About the art</strong> <br>  Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias numquam fugit, exercitationem dolore commodi et est placeat vitae sequi neque provident perspiciatis quam eaque fuga quisquam corrupti, a cum distinctio!</p>
                                                
                                                <p class="text-gray-200 font-medium sm:text-base text-center py-6">Do you Like this piece? <br> <a href="/contact" class="text-cyan-300">Talk to us</a> </p>
                                                
                                                <button type="button" command="close" commandfor="art1-artistname" class="rounded-md bg-indigo-500  px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">close</button>
                                                </div>
                                            </div>
                                        </el-dialog-panel>
                                    </div>
                                </dialog>
                            </el-dialog>

                            <div class="lg:mx-auto shadow-lg backdrop-blur-sm lg:w-70 " id="artwork-card"> 
                                <img src="{{ asset('images/SO-135.webp') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                <div class="mt-4 text-white justify-center lg:text-center text-center">
                                    <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                        <div>
                                            <h3 class="text-lg font-semibold">The begining of time</h3>
                                            <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                        </div>

                                        <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                            <p class="text-sm/6">Oil on Canvas</p>
                                            <p class="text-sm/6">som som </p>
                                            <button type="button" command="show-modal" commandfor="art2-artistname" class="rounded-md bg-indigo-500  px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">View </button>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <el-dialog> <!-- Dialog box -->
                                <dialog id="art2-artistname" class="backdrop:bg-transparent">
                                    <div tabindex="0" class="fixed inset-0 focus:outline-none">
                                        <el-dialog-panel class="el-dialog-body fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900/80  p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                                            <button type="button" command="close" commandfor="art2-artistname" class="-m-2.5 rounded-md p-2.5 text-gray-200">
                                            <span class="sr-only">Close menu</span>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                            <img src="{{ asset('images/SO-135.webp') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                            

                                            <div> 
                                                <h3 class="text-lg text-white text-center font-semibold py-6">Art Title</h3>
                                                <p class="text-sm/6 text-center text-white">by <strong> Vincent Van Goh </strong> </p>
                                                <div class="bg-white/10 backdrop-blur-sm rounded-lg">  <p class="justify-center lg:text-left text-center text-pretty text-gray-300 p-3" > <strong>About the art</strong> <br>  Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias numquam fugit, exercitationem dolore commodi et est placeat vitae sequi neque provident perspiciatis quam eaque fuga quisquam corrupti, a cum distinctio!</p>
                                                
                                                <p class="text-gray-200 font-medium sm:text-base text-center py-6">Do you Like this piece? <br> <a href="#" class="text-cyan-300">Talk to us</a> </p>
                                                <button type="button" command="close" commandfor="art2-artistname" class="text-cyan-300 font-medium text-center p-3" > Close </button>
                                                </div>
                                            </div>
                                        </el-dialog-panel>
                                    </div>
                                </dialog>
                            </el-dialog>


                        </div>
                        
                        <div class="flex gap-6 " id="breakpoint">
                            <div class="lg:mx-auto shadow-lg  lg:w-70" id="artwork-card"> 
                                <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                <div class="mt-4 text-white justify-center lg:text-center text-center">
                                    <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                        <div>
                                            <h3 class="text-lg font-semibold">Starry Night</h3>
                                            <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                        </div>

                                        <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                            <p class="text-sm/6">Oil on Canvas</p>
                                            <p class="text-sm/6">som som </p>
                                            
                                            <button type="button" command="show-modal" commandfor="art3-artistname" class="text-sm/6 font-semibold text-white hover:text-cyan-300"> more info <span aria-hidden="true">></span></button>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <el-dialog> <!-- Dialog box -->
                                <dialog id="art3-artistname" class="backdrop:bg-transparent">
                                    <div tabindex="0" class="fixed inset-0 focus:outline-none">
                                        <el-dialog-panel class="el-dialog-body fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900/80  p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                                            <button type="button" command="close" commandfor="art1-artistname" class="-m-2.5 rounded-md p-2.5 text-gray-200">
                                            <span class="sr-only">Close menu</span>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                            

                                            <div> 
                                                <h3 class="text-lg text-white text-center font-semibold py-6">Art Title</h3>
                                                <p class="text-sm/6 text-center text-white">by <strong> Vincent Van Goh </strong> </p>
                                                <div class="bg-white/10 backdrop-blur-sm rounded-lg">  <p class="justify-center lg:text-left text-center text-pretty text-gray-300 p-3" > <strong>About the art</strong> <br>  Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias numquam fugit, exercitationem dolore commodi et est placeat vitae sequi neque provident perspiciatis quam eaque fuga quisquam corrupti, a cum distinctio!</p>
                                                
                                                <p class="text-gray-200 font-medium sm:text-base text-center py-6">Do you Like this piece? <br> <a href="#" class="text-cyan-300">Talk to us</a> </p>
                                                <button type="button" command="close" commandfor="art3-artistname" class="text-cyan-300 font-medium text-center p-3" > Close </button>
                                                </div>
                                            </div>
                                        </el-dialog-panel>
                                    </div>
                                </dialog>
                            </el-dialog>


                            <div class="lg:mx-auto shadow-lg lg:w-70" id="artwork-card"> 
                                <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                                <div class="mt-4 text-white justify-center lg:text-center text-center">
                                    <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                        <div>
                                            <h3 class="text-lg font-semibold">Starry Night</h3>
                                            <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                        </div>

                                        <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                            <p class="text-sm/6">Oil on Canvas</p>
                                            <p class="text-sm/6">som som </p>
                                            <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                    </div>



                    

                    <!-- Second row of artwork cards -->

                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                    <div class="lg:mx-auto" id="artwork-card"> 
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="lg:mx-auto" id="artwork-card"> 
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="lg:mx-auto" id="artwork-card"> 
                            <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                            <div class="mt-4 text-white justify-center lg:text-center text-center">
                                <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                                    <div>
                                        <h3 class="text-lg font-semibold">Starry Night</h3>
                                        <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                                    </div>

                                    <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                        <p class="text-sm/6">Oil on Canvas</p>
                                        <p class="text-sm/6">som som </p>
                                        <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                    

                </div>
            </div>
        </div>

    </section>

    <section>
      
        <div class="bg-cyan-800">
            <div class="text-center" > <h3 class="font-bold text-balance text-white sm:text-2xl py-3 italic" >Artists</h3>
            </div>
            <!--row begines-->
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 p-6 lg:px-8 max-w-7xl mx-auto">
                <div class="lg:mx-auto shadow-lg " id="artwork-card"> 
                    <a href="images/famous-painters.jpg" > <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" /> </a>
                    <div class="mt-4 text-white justify-center lg:text-center text-center">
                        <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                            <div>
                                <h3 class="text-lg font-semibold">Starry Night</h3>
                                <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                            </div>

                            <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                <p class="text-sm/6">Oil on Canvas</p>
                                <p class="text-sm/6">som som </p>
                                <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="lg:mx-auto shadow-lg " id="artwork-card"> 
                    <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                    <div class="mt-4 text-white justify-center lg:text-center text-center">
                        <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                            <div>
                                <h3 class="text-lg font-semibold">The begining of time</h3>
                                <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                            </div>

                            <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                <p class="text-sm/6">Oil on Canvas</p>
                                <p class="text-sm/6">som som </p>
                                <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="lg:mx-auto shadow-lg " id="artwork-card"> 
                    <img src="{{ asset('images/famous-painters.jpg') }}" alt="Hero Image" class="h-auto max-w-auto object-cover mt-8 rounded-lg shadow-lg shadow-gray-900/10" />
                    <div class="mt-4 text-white justify-center lg:text-center text-center">
                        <div class="flex flex-col md:flex-row items-center gap-9 p-3 lg:px-8 max-w-7xl mx-auto">
                            <div>
                                <h3 class="text-lg font-semibold">Starry Night</h3>
                                <p class="text-sm/6">by <strong> Vincent Van Goh </strong> </p>
                            </div>

                            <div class="justify-center lg:text-left text-center text-pretty text-gray-400">
                                <p class="text-sm/6">Oil on Canvas</p>
                                <p class="text-sm/6">som som </p>
                                <a href="#" class="text-sm/6 font-semibold text-white">more info <span aria-hidden="true">></span></a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </section>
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