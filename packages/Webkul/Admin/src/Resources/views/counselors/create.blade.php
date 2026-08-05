<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.counselors.create-title')
    </x-slot>

    {!! view_render_event('admin.counselors.create.form.before') !!}

    <x-admin::form
        :action="route('admin.counselors.store')"
        method="POST"
    >
        @csrf
        <!-- Header section -->
        <div class="flex flex-col gap-2 rounded-lg border border-gray-300 bg-white text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex items-center justify-between px-4 py-2">
                <div class="flex flex-col gap-2">
                    {!! view_render_event('admin.counselors.create.breadcrumbs.before') !!}

                    <!-- Breadcrumbs -->
                    <x-admin::breadcrumbs
                        name="counselors"
                    />

                    {!! view_render_event('admin.counselors.create.breadcrumbs.after') !!}

                    <!-- Title -->
                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.counselors.create-title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    {!! view_render_event('admin.counselors.create.save_button.before') !!}

                    <!-- Save button -->
                    <button
                        type="submit"
                        class="primary-button"
                    >
                        @lang('admin::app.counselors.save-btn')
                    </button>

                    {!! view_render_event('admin.counselors.create.save_button.after') !!}
                </div>
            </div>

            <div class="flex gap-4 border-t border-gray-300 px-4 py-2 align-top dark:border-gray-800 max-sm:flex-wrap">
                {!! view_render_event('admin.counselors.create.form.name.before') !!}

                <!-- Counselor Name -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.counselors.name')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="name"
                        id="name"
                        rules="required"
                        :label="trans('admin::app.counselors.name')"
                        :placeholder="trans('admin::app.counselors.name')"
                        value="{{ old('name') }}"
                    />

                    <x-admin::form.control-group.error control-name="name" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.create.form.name.after') !!}

                {!! view_render_event('admin.counselors.create.form.email.before') !!}

                <!-- Counselor Email -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.counselors.email')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="email"
                        name="email"
                        id="email"
                        rules="required|email"
                        :label="trans('admin::app.counselors.email')"
                        :placeholder="trans('admin::app.counselors.email')"
                        value="{{ old('email') }}"
                    />

                    <x-admin::form.control-group.error control-name="email" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.create.form.email.after') !!}

                {!! view_render_event('admin.counselors.create.form.phone.before') !!}

                <!-- Counselor Phone -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.counselors.phone')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="phone"
                        id="phone"
                        :label="trans('admin::app.counselors.phone')"
                        :placeholder="trans('admin::app.counselors.phone')"
                        value="{{ old('phone') }}"
                    />

                    <x-admin::form.control-group.error control-name="phone" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.create.form.phone.after') !!}

                {!! view_render_event('admin.counselors.create.form.password.before') !!}

                <!-- Counselor Password -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.counselors.password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        name="password"
                        id="password"
                        rules="required|min:6"
                        :label="trans('admin::app.counselors.password')"
                        :placeholder="trans('admin::app.counselors.password')"
                    />

                    <x-admin::form.control-group.error control-name="password" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.create.form.password.after') !!}

                {!! view_render_event('admin.counselors.create.form.password_confirmation.before') !!}

                <!-- Counselor Password Confirmation -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.counselors.password-confirm')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        rules="required|confirmed"
                        :label="trans('admin::app.counselors.password-confirm')"
                        :placeholder="trans('admin::app.counselors.password-confirm')"
                    />

                    <x-admin::form.control-group.error control-name="password_confirmation" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.counselors.create.form.password_confirmation.after') !!}
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.counselors.create.form.after') !!}
</x-admin::layouts>