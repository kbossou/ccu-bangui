<?php include ('data.php') ?>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- site metas -->
        <title>CCU - {{ __('header.courses') }}</title>

        <link rel="stylesheet" type="text/css" href="{{asset('css/style.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('css/course-cards.css')}}">

        <!-- Responsive-->
        <link rel="stylesheet" href="{{asset('css/responsive.css')}}">

        <script src="../js/script.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>

    <body>

        @include('templates.header')

        <section class="inner-header"
            style="background-image: url('{{asset("images/site/0,2.jpg")}}'); background-position: 0 53%">
            <div class="background-overlayer"></div>
            <div class="inner-header-content">
                <h1>{{ __('header.courses.certified_courses') }}</h1>
                <div class="inner-header-detail">
                    <a href="/">{{ __('header.home') }}</a> 
                    <a href="/courses">{{ __('header.courses') }}</a>
                    <p>{{ __('header.courses.certified_courses') }}</p>
                </div>
            </div>

        </section>


        <div class="main-content text-justify">
            <p>{{ __('header.courses.certified_courses.p') }}</p>
            </br>

            <section class="detail">
                <div class="row">
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="computer_science">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.computer_science') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.computer_science.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.computer_science.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.computer_science.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.computer_science.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.computer_science.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.computer_science.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.computer_science.6') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="conflict_management">
                            <div class="card-header font-bold">{{ __('header.courses.certified_courses.conflict_management') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.conflict_management.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.conflict_management.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.conflict_management.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.conflict_management.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.conflict_management.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.conflict_management.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.conflict_management.6') }} </li>
                                        <li> {{ __('header.courses.certified_courses.conflict_management.7') }} </li>
                                    </ul>
                                </div>
                            </div> 
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="securism">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.securism') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.securism.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.securism.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.6') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.7') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.8') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.9') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.10') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.11') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.12') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.13') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.14') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.15') }} </li>
                                        <li> {{ __('header.courses.certified_courses.securism.16') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="psycho_social_agents">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.psycho_social_agents') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.psycho_social_agents.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.psycho_social_agents.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.psycho_social_agents.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.psycho_social_agents.3') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="5">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.female_leadership') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.female_leadership.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.female_leadership.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.6') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.7') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.8') }} </li>
                                        <li> {{ __('header.courses.certified_courses.female_leadership.9') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="direction_assistant">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.direction_assistant') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.direction_assistant.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.direction_assistant.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.direction_assistant.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.direction_assistant.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.direction_assistant.4') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="humanitarian_coordination">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.humanitarian_coordination') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.humanitarian_coordination.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <!-- <li> {{ __('header.courses.certified_courses.humanitarian_coordination') }} </li> -->
                                        <li>  </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="social_entrepreneurship">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.social_entrepreneurship') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.social_entrepreneurship.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.social_entrepreneurship.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.social_entrepreneurship.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.social_entrepreneurship.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.social_entrepreneurship.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.social_entrepreneurship.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.social_entrepreneurship.6') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="human_communication">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.human_communication') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.human_communication.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.human_communication.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.human_communication.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.human_communication.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.human_communication.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.human_communication.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.human_communication.6') }} </li>
                                        <li> {{ __('header.courses.certified_courses.human_communication.7') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="program_vbg">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.program_vbg') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.program_vbg.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.program_vbg.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.6') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.7') }} </li>
                                        <li> {{ __('header.courses.certified_courses.program_vbg.8') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="data_entry">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.data_entry') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.data_entry.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <!-- <li> {{ __('header.courses.certified_courses.data_entry') }} </li> -->
                                        <li>  </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="#" class="card-link">                            
                            <div class="card text-center bg-light" id="language_courses">
                                <div class="card-header font-bold">{{ __('header.courses.certified_courses.language_courses') }}</div>
                                <div class="card-body">
                                    <p class="card-text ellipsis-3">{{ __('header.courses.certified_courses.language_courses.p') }}</p>
                                    <ul class="modules"style="display: none !important;">
                                        <li> {{ __('header.courses.certified_courses.language_courses.1') }} </li>
                                        <li> {{ __('header.courses.certified_courses.language_courses.2') }} </li>
                                        <li> {{ __('header.courses.certified_courses.language_courses.3') }} </li>
                                        <li> {{ __('header.courses.certified_courses.language_courses.4') }} </li>
                                        <li> {{ __('header.courses.certified_courses.language_courses.5') }} </li>
                                        <li> {{ __('header.courses.certified_courses.language_courses.6') }} </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </section>

            <div id="overlay" class="overlay"style="display: none;">
                <div class="overlay-content">
                    <span class="close-btn" onclick="closeoverlay()">&times;</span>
                    <h2 id="overlay-title"></h2>
                    <p id="overlay-description"></p>
                    <ul id="overlay-modules"></ul>
                </div>
            </div>

        </div>



        @include('templates.footer')


        <script>
            if (window.innerWidth > 1052) {
                document.getElementById("menu").setAttribute("open", "open");
            } else {
                document.getElementById("menu").removeAttribute("open");
            }

        </script>
        <!-- <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script> -->
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>

</html>