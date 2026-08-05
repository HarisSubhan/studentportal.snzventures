<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.leads.view.title', ['title' => strip_tags($lead->title)])
    </x-slot>

    <!-- Content -->
    <div class="relative flex flex-col gap-4">

        {!! view_render_event('admin.leads.view.right.before', ['lead' => $lead]) !!}

        <!-- Main Panel -->
        <div class="flex w-full flex-col gap-4 rounded-lg">
            <!-- Lead Information Header -->
            <div class="flex w-full flex-col gap-2 rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <x-admin::breadcrumbs
                        name="leads.view"
                        :entity="$lead"
                    />
                    
                    <div class="flex flex-wrap gap-2">
                        @if (bouncer()->hasPermission('mail.compose'))
                            <x-admin::activities.actions.mail
                                :entity="$lead"
                                entity-control-name="lead_id"
                            />
                        @endif

                        @if (bouncer()->hasPermission('activities.create'))
                            <x-admin::activities.actions.file
                                :entity="$lead"
                                entity-control-name="lead_id"
                            />
                            <x-admin::activities.actions.note
                                :entity="$lead"
                                entity-control-name="lead_id"
                            />
                            <x-admin::activities.actions.activity
                                :entity="$lead"
                                entity-control-name="lead_id"
                            />
                        @endif
                    </div>
                </div>
                
                @if ($lead->pipeline)
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Pipeline'):</span>
                        <span class="ml-2 inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-sm font-medium text-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
                            {{ $lead->pipeline->name }}
                        </span>
                    </div>
                @endif

                <h1 class="text-lg font-bold dark:text-white">
                    {{ $lead->title }}
                </h1>
            </div>

            <!-- Stages Navigation -->
            @include ('admin::leads.view.stages')

            <!-- Student Portal Data -->
            @if ($studentData)
                <div class="flex w-full flex-col gap-4 rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold dark:text-white">
                            @lang('Student Portal Data')
                        </h3>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleStudentEdit()" class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">
                                @lang('Edit')
                            </button>
                            <form method="POST" action="{{ route('admin.leads.student.delete', $lead->id) }}" onsubmit="return confirm('@lang('Are you sure you want to delete this student?')')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">
                                    @lang('Delete')
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Student Information (View Mode) -->
                    <div id="student-view-mode" class="flex flex-col gap-4">
                        <div class="flex flex-col gap-2 border-b border-gray-300 pb-4 dark:border-gray-800">
                            <h4 class="font-semibold dark:text-white">@lang('Student Information')</h4>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Name'):</span>
                                    <p class="font-medium dark:text-white">{{ $studentData->name }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Email'):</span>
                                    <p class="font-medium dark:text-white">{{ $studentData->email }}</p>
                                </div>
                                
                                @if ($studentData->phone)
                                    <div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Phone'):</span>
                                        <p class="font-medium dark:text-white">{{ $studentData->phone }}</p>
                                    </div>
                                @endif
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Role'):</span>
                                    <p class="font-medium dark:text-white">{{ ucfirst($studentData->role) }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Status'):</span>
                                    <p class="font-medium dark:text-white">
                                        @php
                                            $statusLabels = \Webkul\StudentPortal\Helpers\PipelineHelper::getStageLabels();
                                            $statusColors = \Webkul\StudentPortal\Helpers\PipelineHelper::getStageColors();
                                            $displayStatus = $statusLabels[$studentData->status] ?? ucfirst(str_replace('_', ' ', $studentData->status));
                                            $colorClass = $statusColors[$studentData->status] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $colorClass }}">
                                            {{ $displayStatus }}
                                        </span>
                                    </p>
                                </div>
                                
                                @if ($studentData->counselor_id)
                                    <div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Counselor ID'):</span>
                                        <p class="font-medium dark:text-white">{{ $studentData->counselor_id }}</p>
                                    </div>
                                @endif
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Registered On'):</span>
                                    <p class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($studentData->created_at)->format('D M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Student Information (Edit Mode) -->
                    <div id="student-edit-mode" class="hidden flex-col gap-4">
                        <form method="POST" action="{{ route('admin.leads.student.update', $lead->id) }}" class="flex flex-col gap-4">
                            @csrf
                            <div class="flex flex-col gap-2 border-b border-gray-300 pb-4 dark:border-gray-800">
                                <h4 class="font-semibold dark:text-white">@lang('Edit Student Information')</h4>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1">
                                        <label for="name" class="text-sm text-gray-600 dark:text-gray-400">@lang('Name')</label>
                                        <input type="text" name="name" id="name" value="{{ $studentData->name }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white" required>
                                    </div>
                                    
                                    <div class="flex flex-col gap-1">
                                        <label for="email" class="text-sm text-gray-600 dark:text-gray-400">@lang('Email')</label>
                                        <input type="email" name="email" id="email" value="{{ $studentData->email }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white" required>
                                    </div>
                                    
                                    <div class="flex flex-col gap-1">
                                        <label for="phone" class="text-sm text-gray-600 dark:text-gray-400">@lang('Phone')</label>
                                        <input type="text" name="phone" id="phone" value="{{ $studentData->phone ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                    </div>
                                    
                                    <div class="flex flex-col gap-1">
                                        <label for="status" class="text-sm text-gray-600 dark:text-gray-400">@lang('Status')</label>
                                        <select name="status" id="status" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                            @php $statusLabels = \Webkul\StudentPortal\Helpers\PipelineHelper::getStageLabels(); @endphp
                                            @foreach($statusLabels as $val => $label)
                                                <option value="{{ $val }}" {{ $studentData->status == $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="flex gap-2 pt-4">
                                    <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                        @lang('Save')
                                    </button>
                                    <button type="button" onclick="toggleStudentEdit()" class="rounded-md bg-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                                        @lang('Cancel')
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Application Data -->
                    @if (isset($studentData->application) && $studentData->application)
                        <div class="flex flex-col gap-2 border-b border-gray-300 pb-4 dark:border-gray-800">
                            <div class="flex items-center justify-between">
                                <h4 class="font-semibold dark:text-white">@lang('Application Details')</h4>
                                <button type="button" onclick="toggleApplicationEdit()" class="rounded-md bg-blue-600 px-3 py-1 text-sm font-medium text-white hover:bg-blue-700">
                                    @lang('Edit Application')
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4" id="application-view-mode">
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Current Stage'):</span>
                                    <p class="font-medium dark:text-white">Stage {{ $studentData->application->current_stage }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Completed'):</span>
                                    <p class="font-medium dark:text-white">
                                        {{ $studentData->application->completed ? 'Yes' : 'No' }}
                                    </p>
                                </div>
                                
                                @if ($studentData->application->data)
                                    @php
                                        $appData = json_decode($studentData->application->data, true);
                                    @endphp
                                    
                                    <div class="col-span-2">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Application Data'):</span>
                                        <div class="mt-2 rounded-lg border border-gray-300 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800 space-y-4">
                                            
                                            <!-- Stage 1: Personal & Contact Information -->
                                            <div class="border-b border-gray-200 pb-4 dark:border-gray-700">
                                                <h5 class="font-semibold text-base text-navy-800 dark:text-white mb-3 flex items-center">
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-navy-600 text-white text-xs mr-2">1</span>
                                                    Personal & Contact Information
                                                </h5>
                                                <div class="grid grid-cols-2 gap-3 text-sm ml-8">
                                                    @if(isset($appData['given_name']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Given Name:</span> <span class="font-medium dark:text-white">{{ $appData['given_name'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['family_name']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Family Name:</span> <span class="font-medium dark:text-white">{{ $appData['family_name'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['gender']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Gender:</span> <span class="font-medium dark:text-white">{{ $appData['gender'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['dob']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Date of Birth:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['dob'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['citizenship']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Citizenship:</span> <span class="font-medium dark:text-white">{{ $appData['citizenship'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['passport_no']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Passport No:</span> <span class="font-medium dark:text-white">{{ $appData['passport_no'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['passport_issue']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Passport Issue Date:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['passport_issue'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['passport_expiry']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Passport Expiry:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['passport_expiry'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['country_birth']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Country of Birth:</span> <span class="font-medium dark:text-white">{{ $appData['country_birth'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['place_birth']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Place of Birth:</span> <span class="font-medium dark:text-white">{{ $appData['place_birth'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['email']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Email:</span> <span class="font-medium dark:text-white">{{ $appData['email'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['mobile']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Mobile:</span> <span class="font-medium dark:text-white">{{ $appData['mobile'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['skype']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Skype:</span> <span class="font-medium dark:text-white">{{ $appData['skype'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['street']) || isset($appData['city']))
                                                        <div class="col-span-2">
                                                            <span class="text-gray-600 dark:text-gray-400">Address:</span>
                                                            <span class="font-medium dark:text-white">
                                                                {{ $appData['street'] ?? '' }}{{ $appData['street'] && $appData['city'] ? ', ' : '' }}{{ $appData['city'] ?? '' }}{{ $appData['city'] && $appData['postal'] ? ', ' : '' }}{{ $appData['postal'] ?? '' }}{{ $appData['postal'] && $appData['country'] ? ', ' : '' }}{{ $appData['country'] ?? '' }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Stage 2: Education & Language Background -->
                                            <div class="border-b border-gray-200 pb-4 dark:border-gray-700">
                                                <h5 class="font-semibold text-base text-navy-800 dark:text-white mb-3 flex items-center">
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-navy-600 text-white text-xs mr-2">2</span>
                                                    Education & Language Background
                                                </h5>
                                                <div class="grid grid-cols-2 gap-3 text-sm ml-8">
                                                    @if(isset($appData['edu_level']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Education Level:</span> <span class="font-medium dark:text-white">{{ $appData['edu_level'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['institution']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Institution:</span> <span class="font-medium dark:text-white">{{ $appData['institution'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['program']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Program:</span> <span class="font-medium dark:text-white">{{ $appData['program'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['degree']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Degree:</span> <span class="font-medium dark:text-white">{{ $appData['degree'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['diploma_title']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Diploma Title:</span> <span class="font-medium dark:text-white">{{ $appData['diploma_title'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['edu_start']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Education Start:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['edu_start'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['edu_end']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Education End:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['edu_end'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['cgpa']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">CGPA:</span> <span class="font-medium dark:text-white">{{ $appData['cgpa'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['honors']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Honors:</span> <span class="font-medium dark:text-white">{{ $appData['honors'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['edu_country']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Education Country:</span> <span class="font-medium dark:text-white">{{ $appData['edu_country'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['edu_language']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Language of Instruction:</span> <span class="font-medium dark:text-white">{{ $appData['edu_language'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['native_lang']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Native Language:</span> <span class="font-medium dark:text-white">{{ $appData['native_lang'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['lang1']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Language 1:</span> <span class="font-medium dark:text-white">{{ $appData['lang1'] }} ({{ $appData['lang1_level'] ?? '' }}, {{ $appData['lang1_years'] ?? '' }} years)</span></div>
                                                    @endif
                                                    @if(isset($appData['lang2']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Language 2:</span> <span class="font-medium dark:text-white">{{ $appData['lang2'] }} ({{ $appData['lang2_level'] ?? '' }}, {{ $appData['lang2_years'] ?? '' }} years)</span></div>
                                                    @endif
                                                    @if(isset($appData['preferred_country']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Preferred Country:</span> <span class="font-medium dark:text-white">{{ $appData['preferred_country'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['preferred_universities']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Preferred Universities:</span> <span class="font-medium dark:text-white">{{ $appData['preferred_universities'] }}</span></div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Stage 3: Employment, Motivation & Documents -->
                                            <div>
                                                <h5 class="font-semibold text-base text-navy-800 dark:text-white mb-3 flex items-center">
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-navy-600 text-white text-xs mr-2">3</span>
                                                    Employment, Motivation & Additional Info
                                                </h5>
                                                <div class="grid grid-cols-2 gap-3 text-sm ml-8">
                                                    @if(isset($appData['company']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Company:</span> <span class="font-medium dark:text-white">{{ $appData['company'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['sector']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Sector:</span> <span class="font-medium dark:text-white">{{ $appData['sector'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['position']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Position:</span> <span class="font-medium dark:text-white">{{ $appData['position'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['emp_start']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Employment Start:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['emp_start'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['emp_end']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Employment End:</span> <span class="font-medium dark:text-white">{{ \Carbon\Carbon::parse($appData['emp_end'])->format('D M d, Y') }}</span></div>
                                                    @endif
                                                    @if(isset($appData['currently_employed']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Currently Employed:</span> <span class="font-medium dark:text-white">{{ $appData['currently_employed'] ? 'Yes' : 'No' }}</span></div>
                                                    @endif
                                                    @if(isset($appData['stayed_abroad']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Stayed Abroad:</span> <span class="font-medium dark:text-white">{{ $appData['stayed_abroad'] ? 'Yes' : 'No' }}</span></div>
                                                    @endif
                                                    @if(isset($appData['abroad_details']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Abroad Details:</span> <span class="font-medium dark:text-white">{{ $appData['abroad_details'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['mot_why_program']))
                                                        <div class="col-span-2">
                                                            <span class="text-gray-600 dark:text-gray-400">Why This Program:</span>
                                                            <p class="font-medium dark:text-white mt-1">{{ $appData['mot_why_program'] }}</p>
                                                        </div>
                                                    @endif
                                                    @if(isset($appData['mot_expect']))
                                                        <div class="col-span-2">
                                                            <span class="text-gray-600 dark:text-gray-400">Expectations:</span>
                                                            <p class="font-medium dark:text-white mt-1">{{ $appData['mot_expect'] }}</p>
                                                        </div>
                                                    @endif
                                                    @if(isset($appData['mot_suitable']))
                                                        <div class="col-span-2">
                                                            <span class="text-gray-600 dark:text-gray-400">Why Suitable:</span>
                                                            <p class="font-medium dark:text-white mt-1">{{ $appData['mot_suitable'] }}</p>
                                                        </div>
                                                    @endif
                                                    @if(isset($appData['mot_goals']))
                                                        <div class="col-span-2">
                                                            <span class="text-gray-600 dark:text-gray-400">Goals:</span>
                                                            <p class="font-medium dark:text-white mt-1">{{ $appData['mot_goals'] }}</p>
                                                        </div>
                                                    @endif
                                                    @if(isset($appData['medical']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Medical:</span> <span class="font-medium dark:text-white">{{ $appData['medical'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['additional']))
                                                        <div class="col-span-2"><span class="text-gray-600 dark:text-gray-400">Additional Info:</span> <span class="font-medium dark:text-white">{{ $appData['additional'] }}</span></div>
                                                    @endif
                                                    @if(isset($appData['source']))
                                                        <div><span class="text-gray-600 dark:text-gray-400">Source:</span> <span class="font-medium dark:text-white">{{ $appData['source'] }}</span></div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Application Edit Mode -->
                            <div id="application-edit-mode" class="hidden">
                                <form method="POST" action="{{ route('admin.leads.student.application.update', $lead->id) }}" class="flex flex-col gap-4">
                                    @csrf
                                    @php
                                        $appData = isset($studentData->application->data) ? json_decode($studentData->application->data, true) : [];
                                    @endphp
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Given Name</label>
                                            <input type="text" name="given_name" value="{{ $appData['given_name'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Family Name</label>
                                            <input type="text" name="family_name" value="{{ $appData['family_name'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Gender</label>
                                            <input type="text" name="gender" value="{{ $appData['gender'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Date of Birth</label>
                                            <input type="date" name="dob" value="{{ $appData['dob'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Citizenship</label>
                                            <input type="text" name="citizenship" value="{{ $appData['citizenship'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Passport No</label>
                                            <input type="text" name="passport_no" value="{{ $appData['passport_no'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Passport Issue Date</label>
                                            <input type="date" name="passport_issue" value="{{ $appData['passport_issue'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Passport Expiry</label>
                                            <input type="date" name="passport_expiry" value="{{ $appData['passport_expiry'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Country of Birth</label>
                                            <input type="text" name="country_birth" value="{{ $appData['country_birth'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Place of Birth</label>
                                            <input type="text" name="place_birth" value="{{ $appData['place_birth'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Email</label>
                                            <input type="email" name="email" value="{{ $appData['email'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Mobile</label>
                                            <input type="text" name="mobile" value="{{ $appData['mobile'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Skype</label>
                                            <input type="text" name="skype" value="{{ $appData['skype'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Street</label>
                                            <input type="text" name="street" value="{{ $appData['street'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">City</label>
                                            <input type="text" name="city" value="{{ $appData['city'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Postal</label>
                                            <input type="text" name="postal" value="{{ $appData['postal'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Country</label>
                                            <input type="text" name="country" value="{{ $appData['country'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Education Level</label>
                                            <input type="text" name="edu_level" value="{{ $appData['edu_level'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Institution</label>
                                            <input type="text" name="institution" value="{{ $appData['institution'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Program</label>
                                            <input type="text" name="program" value="{{ $appData['program'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Degree</label>
                                            <input type="text" name="degree" value="{{ $appData['degree'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Diploma Title</label>
                                            <input type="text" name="diploma_title" value="{{ $appData['diploma_title'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Education Start</label>
                                            <input type="date" name="edu_start" value="{{ $appData['edu_start'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Education End</label>
                                            <input type="date" name="edu_end" value="{{ $appData['edu_end'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">CGPA</label>
                                            <input type="text" name="cgpa" value="{{ $appData['cgpa'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Honors</label>
                                            <input type="text" name="honors" value="{{ $appData['honors'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Education Country</label>
                                            <input type="text" name="edu_country" value="{{ $appData['edu_country'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language of Instruction</label>
                                            <input type="text" name="edu_language" value="{{ $appData['edu_language'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Native Language</label>
                                            <input type="text" name="native_lang" value="{{ $appData['native_lang'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language 1</label>
                                            <input type="text" name="lang1" value="{{ $appData['lang1'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language 1 Level</label>
                                            <input type="text" name="lang1_level" value="{{ $appData['lang1_level'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language 1 Years</label>
                                            <input type="text" name="lang1_years" value="{{ $appData['lang1_years'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language 2</label>
                                            <input type="text" name="lang2" value="{{ $appData['lang2'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language 2 Level</label>
                                            <input type="text" name="lang2_level" value="{{ $appData['lang2_level'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Language 2 Years</label>
                                            <input type="text" name="lang2_years" value="{{ $appData['lang2_years'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Preferred Country</label>
                                            <input type="text" name="preferred_country" value="{{ $appData['preferred_country'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Preferred Universities</label>
                                            <input type="text" name="preferred_universities" value="{{ $appData['preferred_universities'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Company</label>
                                            <input type="text" name="company" value="{{ $appData['company'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Sector</label>
                                            <input type="text" name="sector" value="{{ $appData['sector'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Position</label>
                                            <input type="text" name="position" value="{{ $appData['position'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Employment Start</label>
                                            <input type="date" name="emp_start" value="{{ $appData['emp_start'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Employment End</label>
                                            <input type="date" name="emp_end" value="{{ $appData['emp_end'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Currently Employed</label>
                                            <select name="currently_employed" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                                <option value="" {{ empty($appData['currently_employed']) ? 'selected' : '' }}>--</option>
                                                <option value="1" {{ ($appData['currently_employed'] ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                                <option value="0" {{ ($appData['currently_employed'] ?? '') === '0' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Stayed Abroad</label>
                                            <select name="stayed_abroad" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                                <option value="" {{ empty($appData['stayed_abroad']) ? 'selected' : '' }}>--</option>
                                                <option value="1" {{ ($appData['stayed_abroad'] ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                                <option value="0" {{ ($appData['stayed_abroad'] ?? '') === '0' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Abroad Details</label>
                                            <textarea name="abroad_details" rows="3" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['abroad_details'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Why This Program</label>
                                            <textarea name="mot_why_program" rows="3" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['mot_why_program'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Expectations</label>
                                            <textarea name="mot_expect" rows="3" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['mot_expect'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Why Suitable</label>
                                            <textarea name="mot_suitable" rows="3" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['mot_suitable'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Goals</label>
                                            <textarea name="mot_goals" rows="3" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['mot_goals'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Medical</label>
                                            <textarea name="medical" rows="2" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['medical'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-span-2 flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Additional Info</label>
                                            <textarea name="additional" rows="2" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ $appData['additional'] ?? '' }}</textarea>
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="text-sm text-gray-600 dark:text-gray-400">Source</label>
                                            <input type="text" name="source" value="{{ $appData['source'] ?? '' }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                        </div>
                                    </div>
                                    <div class="flex gap-2 pt-4">
                                        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                            @lang('Save Application')
                                        </button>
                                        <button type="button" onclick="toggleApplicationEdit()" class="rounded-md bg-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-400 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                                            @lang('Cancel')
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Documents -->
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-semibold dark:text-white">@lang('Documents')</h4>
                        </div>
                        
                        @if ($studentDocuments->count() > 0)
                            @foreach ($studentDocuments as $category => $documents)
                                <div class="mb-4">
                                    <h5 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        @if($category == 'admission')
                                            @lang('Admission Documents')
                                        @elseif($category == 'visa')
                                            @lang('Visa Documents')
                                        @else
                                            {{ ucfirst($category) }}
                                        @endif
                                    </h5>
                                    
                                    <div class="grid grid-cols-1 gap-2 md:grid-cols-2 lg:grid-cols-3">
                                        @foreach ($documents as $document)
                                            <div class="flex items-center justify-between rounded-lg border border-gray-300 bg-white p-3 dark:border-gray-700 dark:bg-gray-800">
                                                <div class="flex flex-col gap-1">
                                                    <span class="text-sm font-medium dark:text-white">{{ $document->label }}</span>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                                        @lang('Uploaded'): {{ \Carbon\Carbon::parse($document->created_at)->format('D M d, Y') }}
                                                    </span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('admin.leads.student-documents.view', [$lead->id, $document->id]) }}" 
                                                       target="_blank" 
                                                       class="text-brandColor hover:underline"
                                                       title="@lang('View Document')">
                                                        <i class="icon-eye text-2xl"></i>
                                                    </a>
                                                    <a href="{{ route('admin.leads.student-documents.download', [$lead->id, $document->id]) }}" 
                                                       target="_blank" 
                                                       class="text-brandColor hover:underline"
                                                       title="@lang('Download')">
                                                        <i class="icon-download text-2xl"></i>
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.leads.student.documents.delete', [$lead->id, $document->id]) }}" 
                                                          onsubmit="return confirm('@lang('Delete this document?')')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-700" title="@lang('Delete Document')">
                                                            <i class="icon-trash text-2xl"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-sm text-gray-600 dark:text-gray-300">@lang('No documents uploaded yet')</p>
                        @endif
                        
                        <!-- Upload Document Form -->
                        <div class="rounded-lg border border-dashed border-gray-300 p-4 dark:border-gray-700">
                            <h5 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">@lang('Upload New Document')</h5>
                            <form method="POST" action="{{ route('admin.leads.student.documents.upload', $lead->id) }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
                                @csrf
                                <div class="flex flex-col gap-1">
                                    <label for="slug" class="text-sm text-gray-600 dark:text-gray-400">@lang('Document Type')</label>
                                    <select name="slug" id="slug" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white" required>
                                        <option value="">@lang('Select type')</option>
                                        <optgroup label="@lang('Admission Documents')">
                                            @foreach (\Webkul\StudentPortal\Http\Controllers\DocumentController::ADMISSION_DOCS as $slug => $label)
                                                <option value="{{ $slug }}">{{ $label }}</option>
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="@lang('Visa Documents')">
                                            @foreach (\Webkul\StudentPortal\Http\Controllers\DocumentController::VISA_DOCS as $slug => $label)
                                                <option value="{{ $slug }}">{{ $label }}</option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="file" class="text-sm text-gray-600 dark:text-gray-400">@lang('File')</label>
                                    <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white" required>
                                </div>
                                <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                                    @lang('Upload')
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <!-- No Student Data -->
                <div class="flex w-full flex-col gap-4 rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold dark:text-white">
                            @lang('Student Portal Data')
                        </h3>
                        <form method="POST" action="{{ route('admin.leads.student.create', $lead->id) }}">
                            @csrf
                            <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">
                                @lang('Create Student')
                            </button>
                        </form>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-300">@lang('No student portal data found for this lead. Click "Create Student" to create a student account linked to this lead.')</p>
                </div>
            @endif

            <!-- Activities -->
            {!! view_render_event('admin.leads.view.activities.before', ['lead' => $lead]) !!}

            <x-admin::activities
                :endpoint="route('admin.leads.activities.index', $lead->id)"
                :email-detach-endpoint="route('admin.leads.emails.detach', $lead->id)"
                :activeType="request()->query('tab') ?? (request()->query('from') === 'quotes' ? 'quotes' : 'all')"
                :extra-types="[
                    ['name' => 'description', 'label' => trans('admin::app.leads.view.tabs.description')],
                    ['name' => 'products', 'label' => trans('admin::app.leads.view.tabs.products')],
                    ['name' => 'quotes', 'label' => trans('admin::app.leads.view.tabs.quotes')],
                ]"
            >
                <!-- Products -->
                <x-slot:products>
                    @include ('admin::leads.view.products')
                </x-slot>

                <!-- Quotes -->
                <x-slot:quotes>
                    @include ('admin::leads.view.quotes')
                </x-slot>

                <!-- Description -->
                <x-slot:description>
                    <div class="p-4 dark:text-white">
                        {{ $lead->description }}
                    </div>
                </x-slot>
            </x-admin::activities>

            {!! view_render_event('admin.leads.view.activities.after', ['lead' => $lead]) !!}
        </div>

        {!! view_render_event('admin.leads.view.right.after', ['lead' => $lead]) !!}
    </div>
</x-admin::layouts>

<script>
    function toggleStudentEdit() {
        const viewMode = document.getElementById('student-view-mode');
        const editMode = document.getElementById('student-edit-mode');
        
        if (viewMode && editMode) {
            viewMode.classList.toggle('hidden');
            editMode.classList.toggle('hidden');
            editMode.classList.toggle('flex');
        }
    }
    
    function toggleApplicationEdit() {
        const viewMode = document.getElementById('application-view-mode');
        const editMode = document.getElementById('application-edit-mode');
        
        if (viewMode && editMode) {
            viewMode.classList.toggle('hidden');
            editMode.classList.toggle('hidden');
            editMode.classList.toggle('flex');
        }
    }
</script>