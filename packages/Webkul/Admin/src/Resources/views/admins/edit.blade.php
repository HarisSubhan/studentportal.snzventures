<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.admins.edit.title')
    </x-slot>

    {!! view_render_event('admin.admins.edit.before') !!}

    <div class="flex flex-col gap-4">
        <!-- Breadcrumbs -->
        <x-admin::breadcrumbs name="admins" />

        <div class="text-xl font-bold dark:text-white">
            @lang('admin::app.admins.edit.title')
        </div>

        <x-admin::form
            v-slot="{ meta, values, errors, handleSubmit }"
            as="div"
        >
            <form
                @submit="handleSubmit($event, update)"
                ref="adminForm"
            >
                {!! view_render_event('admin.admins.edit.form_controls.before') !!}

                <!-- Name -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.admins.edit.name')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        id="name"
                        name="name"
                        rules="required"
                        v-model="admin.name"
                        :label="trans('admin::app.admins.edit.name')"
                        :placeholder="trans('admin::app.admins.edit.name')"
                    />

                    <x-admin::form.control-group.error control-name="name" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.edit.form.name.after') !!}

                <!-- Email -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.admins.edit.email')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="email"
                        id="email"
                        name="email"
                        v-model="admin.email"
                        rules="required|email"
                        :label="trans('admin::app.admins.edit.email')"
                        :placeholder="trans('admin::app.admins.edit.email')"
                    />

                    <x-admin::form.control-group.error control-name="email" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.edit.form.email.after') !!}

                <!-- Phone -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.admins.edit.phone')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        id="phone"
                        name="phone"
                        v-model="admin.phone"
                        :label="trans('admin::app.admins.edit.phone')"
                        :placeholder="trans('admin::app.admins.edit.phone')"
                    />

                    <x-admin::form.control-group.error control-name="phone" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.edit.form.phone.after') !!}

                <!-- Password -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.admins.edit.password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        id="password"
                        name="password"
                        ::rules="admin.password ? 'required|min:6' : ''"
                        v-model="admin.password"
                        :label="trans('admin::app.admins.edit.password')"
                        :placeholder="trans('admin::app.admins.edit.password')"
                        ref="password"
                    />

                    <x-admin::form.control-group.error control-name="password" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.edit.form.password.after') !!}

                <!-- Confirm Password -->
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.admins.edit.confirm-password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        ::rules="admin.password ? 'confirmed:@password' : ''"
                        v-model="admin.confirm_password"
                        :label="trans('admin::app.admins.edit.password')"
                        :placeholder="trans('admin::app.admins.edit.confirm-password')"
                    />

                    <x-admin::form.control-group.error control-name="confirm_password" />
                </x-admin::form.control-group>

                {!! view_render_event('admin.admins.edit.form.confirm_password.after') !!}

                <div class="flex items-center gap-x-2.5">
                    {!! view_render_event('admin.admins.edit.form_controls.after') !!}

                    <!-- Update Button -->
                    <x-admin::button
                        button-type="submit"
                        class="primary-button justify-center"
                        :title="trans('admin::app.admins.edit.save-btn')"
                        ::loading="isProcessing"
                        ::disabled="isProcessing"
                    />

                    {!! view_render_event('admin.admins.edit.form_controls.after') !!}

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

    {!! view_render_event('admin.admins.edit.after') !!}

    @pushOnce('scripts')
        <script type="module">
            app.component('v-admin-edit', {
                template: '#admin-edit-template',

                data() {
                    return {
                        isProcessing: false,

                        admin: @json($admin),
                    };
                },

                mounted() {
                    this.admin.password = '';
                    this.admin.confirm_password = '';
                },

                methods: {
                    update(params, { resetForm, setErrors }) {
                        const formData = new FormData(this.$refs.adminForm);

                        formData.append('_method', 'put');

                        this.isProcessing = true;

                        this.$axios.post('{{ route('admin.admins.update', $admin->id) }}', formData, {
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