<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.leads.view.title', ['title' => strip_tags($lead->title)])
    </x-slot>

    <!-- Content -->
    <div class="relative flex gap-4 max-lg:flex-wrap">

        <!-- Left Panel -->
        {!! view_render_event('admin.leads.view.left.before', ['lead' => $lead]) !!}

        <div class="max-lg:min-w-full max-lg:max-w-full [&>div:last-child]:border-b-0 lg:sticky lg:top-[73px] flex min-w-[394px] max-w-[394px] flex-col self-start rounded-lg border border-gray-300 bg-white dark:border-gray-800 dark:bg-gray-900">
            <!-- Lead Information -->
                <div class="flex w-full flex-col gap-2 border-b border-gray-300 p-4 dark:border-gray-800">
                    <!-- Breadcrumb's -->
                    <div class="flex items-center justify-between">
                        <x-admin::breadcrumbs
                            name="leads.view"
                            :entity="$lead"
                        />
                    </div>
                    
                    <!-- Pipeline Name -->
                    @if ($lead->pipeline)
                        <div class="mt-2">
                            <span class="text-sm text-gray-600 dark:text-gray-400">@lang('Pipeline'):</span>
                            <span class="ml-2 inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-sm font-medium text-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
                                {{ $lead->pipeline->name }}
                            </span>
                        </div>
                    @endif

                <div class="mb-2">
                    @if (($days = $lead->rotten_days) > 0)
                        @php
                            $lead->tags->prepend([
                                'name' => '<span class="icon-rotten text-base"></span>' . trans('admin::app.leads.view.rotten-days', ['days' => $days]),
                                'color' => '#FEE2E2'
                            ]);
                        @endphp
                    @endif

                    {!! view_render_event('admin.leads.view.tags.before', ['lead' => $lead]) !!}

                    <!-- Tags -->
                    <x-admin::tags
                        :attach-endpoint="route('admin.leads.tags.attach', $lead->id)"
                        :detach-endpoint="route('admin.leads.tags.detach', $lead->id)"
                        :added-tags="$lead->tags"
                    />

                    {!! view_render_event('admin.leads.view.tags.after', ['lead' => $lead]) !!}
                </div>


                {!! view_render_event('admin.leads.view.title.before', ['lead' => $lead]) !!}

                <!-- Title -->
                <h1 class="text-lg font-bold dark:text-white">
                    {{ $lead->title }}
                </h1>

                {!! view_render_event('admin.leads.view.title.after', ['lead' => $lead]) !!}

                <!-- Activity Actions -->
                <div class="flex flex-wrap gap-2">
                    {!! view_render_event('admin.leads.view.actions.before', ['lead' => $lead]) !!}

                    @if (bouncer()->hasPermission('mail.compose'))
                        <!-- Mail Activity Action -->
                        <x-admin::activities.actions.mail
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />
                    @endif

                    @if (bouncer()->hasPermission('activities.create'))
                        <!-- File Activity Action -->
                        <x-admin::activities.actions.file
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />

                        <!-- Note Activity Action -->
                        <x-admin::activities.actions.note
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />

                        <!-- Activity Action -->
                        <x-admin::activities.actions.activity
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />
                    @endif

                    {!! view_render_event('admin.leads.view.actions.after', ['lead' => $lead]) !!}
                </div>
            </div>

            <!-- Contact Person -->
            @include ('admin::leads.view.person')
        </div>

        {!! view_render_event('admin.leads.view.left.after', ['lead' => $lead]) !!}

        {!! view_render_event('admin.leads.view.right.before', ['lead' => $lead]) !!}

        <!-- Right Panel -->
        <div class="flex w-full flex-col gap-4 rounded-lg">
            <!-- Stages Navigation -->
            @include ('admin::leads.view.stages')

            <!-- Student Portal Data -->
            @if ($studentData)
                {!! view_render_event('admin.leads.view.student.before', ['lead' => $lead, 'studentData' => $studentData]) !!}

                <div class="flex w-full flex-col gap-4 rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="text-lg font-bold dark:text-white">
                        @lang('Student Portal Data')
                    </h3>

                    <!-- Student Information -->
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
                                        $statusLabels = [
                                            'new' => 'New',
                                            'follow_up' => 'Under Review',
                                            'prospect' => 'Application Sent',
                                            'negotiation' => 'University Accepted',
                                            'won' => 'Visa Processing',
                                            'lost' => 'Enrolled',
                                            'reject' => 'Reject',
                                        ];
                                        $statusColors = [
                                            'new' => 'bg-gray-100 text-gray-800',
                                            'follow_up' => 'bg-yellow-100 text-yellow-800',
                                            'prospect' => 'bg-blue-100 text-blue-800',
                                            'negotiation' => 'bg-green-100 text-green-800',
                                            'won' => 'bg-purple-100 text-purple-800',
                                            'lost' => 'bg-teal-100 text-teal-800',
                                            'reject' => 'bg-red-100 text-red-800',
                                        ];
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

                    <!-- Application Data -->
                    @if (isset($studentData->application) && $studentData->application)
                        <div class="flex flex-col gap-2 border-b border-gray-300 pb-4 dark:border-gray-800">
                            <h4 class="font-semibold dark:text-white">@lang('Application Details')</h4>
                            
                            <div class="grid grid-cols-2 gap-4">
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
                        </div>
                    @endif

                    <!-- Documents -->
                    @if ($studentDocuments->count() > 0)
                        <div class="flex flex-col gap-2">
                            <h4 class="font-semibold dark:text-white">@lang('Documents')</h4>
                            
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
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col gap-2">
                            <h4 class="font-semibold dark:text-white">@lang('Documents')</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300">@lang('No documents uploaded yet')</p>
                        </div>
                    @endif
                </div>

                {!! view_render_event('admin.leads.view.student.after', ['lead' => $lead, 'studentData' => $studentData]) !!}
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
