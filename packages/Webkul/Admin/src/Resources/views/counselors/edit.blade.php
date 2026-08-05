<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.counselors.edit.title')
    </x-slot>

    {!! view_render_event('admin.counselors.edit.form.before', ['counselor' => $counselor]) !!}

    <x-admin::form
        :action="route('admin.counselors.update', $counselor->id)"
        method="PUT"
    >
        @csrf
        <!-- Header section -->
        <div class="flex flex-col gap-2 rounded-lg border border-gray-300 bg-white text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex items-center justify-between px-4 py-2">
                <div class="flex flex-col gap-2">
                    {!! view_render_event('admin.counselors.edit.breadcrumbs.before', ['counselor' => $counselor]) !!}

                    <!-- Breadcrumbs -->
                    <x-admin::breadcrumbs
                        name="counselors"
                    />

                    {!! view_render_event('admin.counselors.edit.breadcrumbs.after', ['counselor' => $counselor]) !!}

                    <!-- Title -->
                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.counselors.edit.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    {!! view_render_event('admin.counselors.edit.save_button.before', ['counselor' => $counselor]) !!}

                    <!-- Save button -->
                    <button
                        type="submit"
                        class="primary-button"
                    >
                        @lang('admin::app.counselors.edit.save-btn')
                    </button>

                    {!! view_render_event('admin.counselors.edit.save_button.after', ['counselor' => $counselor]) !!}
                </div>
            </div>

            <div class="flex gap-4 border-t border-gray-300 px-4 py-2 align-top dark:border-gray-800 max-sm:flex-wrap">
                {!! view_render_event('admin.counselors.edit.form.name.before', ['counselor' => $counselor]) !!}

                <!-- Counselor Name -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.counselors.edit.name')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="name"
                        id="name"
                        rules="required"
                        :label="trans('admin::app.counselors.edit.name')"
                        :placeholder="trans('admin::app.counselors.edit.name')"
                        value="{{ old('name', $counselor->name) }}"
                    />

                    <x-admin::form.control-group.error control-name="name" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.edit.form.name.after', ['counselor' => $counselor]) !!}

                {!! view_render_event('admin.counselors.edit.form.email.before', ['counselor' => $counselor]) !!}

                <!-- Counselor Email -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.counselors.edit.email')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="email"
                        name="email"
                        id="email"
                        rules="required|email"
                        :label="trans('admin::app.counselors.edit.email')"
                        :placeholder="trans('admin::app.counselors.edit.email')"
                        value="{{ old('email', $counselor->email) }}"
                    />

                    <x-admin::form.control-group.error control-name="email" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.edit.form.email.after', ['counselor' => $counselor]) !!}

                {!! view_render_event('admin.counselors.edit.form.phone.before', ['counselor' => $counselor]) !!}

                <!-- Counselor Phone -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.counselors.edit.phone')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="phone"
                        id="phone"
                        :label="trans('admin::app.counselors.edit.phone')"
                        :placeholder="trans('admin::app.counselors.edit.phone')"
                        value="{{ old('phone', $counselor->phone) }}"
                    />

                    <x-admin::form.control-group.error control-name="phone" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.edit.form.phone.after', ['counselor' => $counselor]) !!}

                {!! view_render_event('admin.counselors.edit.form.password.before', ['counselor' => $counselor]) !!}

                <!-- Counselor Password (Optional) -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.counselors.edit.password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        name="password"
                        id="password"
                        rules="min:6"
                        :label="trans('admin::app.counselors.edit.password')"
                        :placeholder="trans('admin::app.counselors.edit.password-placeholder')"
                    />

                    <x-admin::form.control-group.error control-name="password" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.edit.form.password.after', ['counselor' => $counselor]) !!}

                {!! view_render_event('admin.counselors.edit.form.password_confirmation.before', ['counselor' => $counselor]) !!}

                <!-- Counselor Password Confirmation -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.counselors.edit.password-confirm')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        rules="confirmed"
                        :label="trans('admin::app.counselors.edit.password-confirm')"
                        :placeholder="trans('admin::app.counselors.edit.password-confirm')"
                    />

                    <x-admin::form.control-group.error control-name="password_confirmation" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.edit.form.password_confirmation.after', ['counselor' => $counselor]) !!}
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.counselors.edit.form.after', ['counselor' => $counselor]) !!}
</x-admin::layouts>