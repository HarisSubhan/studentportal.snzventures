<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.admins.create.title')
    </x-slot>

    {!! view_render_event('admin.admins.create.before') !!}

    <div class="flex flex-col gap-4">
        <!-- Breadcrumbs -->
        <x-admin::breadcrumbs name="admins" />

        <div class="text-xl font-bold dark:text-white">
            @lang('admin::app.admins.create.title')
        </div>

        <x-admin::form
            v-slot="{ meta, values, errors, handleSubmit }"
            as="div"
        >
            <form
                @submit="handleSubmit($event, store)"
                ref="adminForm"
            >
                {!! view_render_event('admin.admins.create.form_controls.before') !!}

                <!-- Name -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.admins.create.name')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        id="name"
                        name="name"
                        rules="required"
                        v-model="admin.name"
                        :label="trans('admin::app.admins.create.name')"
                        :placeholder="trans('admin::app.admins.create.name')"
                    />

                    <x-admin::form.control-group.error control-name="name" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.create.form.name.after') !!}

                <!-- Email -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.admins.create.email')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="email"
                        id="email"
                        name="email"
                        v-model="admin.email"
                        rules="required|email"
                        :label="trans('admin::app.admins.create.email')"
                        :placeholder="trans('admin::app.admins.create.email')"
                    />

                    <x-admin::form.control-group.error control-name="email" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.create.form.email.after') !!}

                <!-- Phone -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.admins.create.phone')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        id="phone"
                        name="phone"
                        v-model="admin.phone"
                        :label="trans('admin::app.admins.create.phone')"
                        :placeholder="trans('admin::app.admins.create.phone')"
                    />

                    <x-admin::form.control-group.error control-name="phone" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.create.form.phone.after') !!}

                <!-- Password -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.admins.create.password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        id="password"
                        name="password"
                        rules="required|min:6"
                        v-model="admin.password"
                        :label="trans('admin::app.admins.create.password')"
                        :placeholder="trans('admin::app.admins.create.password')"
                        ref="password"
                    />

                    <x-admin::form.control-group.error control-name="password" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.create.form.password.after') !!}

                <!-- Confirm Password -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.admins.create.confirm-password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        rules="confirmed:@password"
                        v-model="admin.confirm_password"
                        :label="trans('admin::app.admins.create.password')"
                        :placeholder="trans('admin::app.admins.create.confirm-password')"
                    />

                    <x-admin::form.control-group.error control-name="confirm_password" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.create.form.confirm_password.after') !!}

                <div class="flex items-center gap-x-2.5">
                    {!! view_render_event('admin.admins.create.form_controls.after') !!}

                    <!-- Save Button -->
                    <x-admin::button
                        button-type="submit"
                        class="primary-button justify-center"
                        :title="trans('admin::app.admins.create.save-btn')"
                        ::loading="isProcessing"
                        ::disabled="isProcessing"
                    />

                    {!! view_render_event('admin.admins.create.form_controls.after') !!}

                    <!-- Cancel Button -->
                    <a href="{{ route('admin.admins.index') }}">
                        <x-admin::button
                            class="secondary-button justify-center"
                            :title="trans('admin::app.cancel')"
                        />
                    </a>
                </div>
            </form>
        </x-admin::form>
    </div>

    {!! view_render_event('admin.admins.create.after') !!}

    @pushOnce('scripts')
        <script type="module">
            app.component('v-admin-create', {
                template: '#admin-create-template',

                data() {
                    return {
                        isProcessing: false,

                        admin: {
                            name: '',
                            email: '',
                            phone: '',
                            password: '',
                            confirm_password: '',
                        },
                    };
                },

                methods: {
                    store(params, { resetForm, setErrors }) {
                        const formData = new FormData(this.$refs.adminForm);

                        this.isProcessing = true;

                        this.$axios.post('{{ route('admin.admins.store') }}', formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data',
                            }
                        })
                        .then(response => {
                            this.isProcessing = false;

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });

                            window.location.href = '{{ route('admin.admins.index') }}';
                        })
                        .catch(error => {
                            this.isProcessing = false;

                            if (error.response && error.response.status === 422) {
                                setErrors(error.response.data.errors);
                            } else if (error.response) {
                                this.$emitter.emit('add-flash', { 
                                    type: 'error', 
                                    message: error.response.data.message || 'An error occurred' 
                                });
                            }
                        });
                    },
                },
            });
        </script>
    @endPushOnce
</x-admin::layouts>