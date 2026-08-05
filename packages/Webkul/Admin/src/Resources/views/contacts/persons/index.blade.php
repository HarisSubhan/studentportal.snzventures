<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.contacts.persons.index.title')
    </x-slot>

    <div class="flex flex-col gap-4">
        <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                <x-admin::breadcrumbs name="contacts.persons" />

                <div class="text-xl font-bold dark:text-white">
                    @lang('admin::app.contacts.persons.index.title')
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                <!-- Export Modal -->
                <x-admin::datagrid.export :src="route('admin.contacts.persons.index')" />
            </div>
        </div>

        {!! view_render_event('admin.persons.index.datagrid.before') !!}

        <v-persons>
            <x-admin::shimmer.datagrid :is-multi-row="true"/>
        </v-persons>

        @pushOnce('styles')
            <style>
                /* ===================================================================
                   Persons Table – Premium Styling
                   Fully left-aligned, excellent readability, dark mode support.
                   =================================================================== */

                /* ----- Header Row (div-based datagrid) ----- */
                .persons-table .datagrid-header-row {
                    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                    border-bottom: 2px solid #e2e8f0;
                    border-radius: 0.5rem 0.5rem 0 0;
                }
                .dark .persons-table .datagrid-header-row {
                    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                    border-bottom: 2px solid #334155;
                }

                .persons-table .th-label {
                    display: flex;
                    align-items: center;
                    gap: 0.375rem;
                    font-weight: 700 !important;
                    font-size: 0.7rem !important;
                    letter-spacing: 0.04em;
                    text-transform: uppercase;
                    color: #475569 !important;
                    white-space: nowrap;
                }
                .dark .persons-table .th-label {
                    color: #94a3b8 !important;
                }

                .persons-table .th-label.sortable {
                    cursor: pointer;
                    user-select: none;
                }
                .persons-table .th-label.sortable:hover {
                    color: #1e293b !important;
                }
                .dark .persons-table .th-label.sortable:hover {
                    color: #e2e8f0 !important;
                }

                .persons-table .th-label .sort-icon {
                    font-size: 0.85rem;
                    color: #64748b;
                    transition: transform 0.15s ease;
                }
                .dark .persons-table .th-label .sort-icon {
                    color: #64748b;
                }

                /* ----- Body Rows (div-based datagrid) ----- */
                .persons-table .datagrid-body-row {
                    transition: all 0.2s ease;
                    border-bottom: 1px solid #f1f5f9;
                }
                .dark .persons-table .datagrid-body-row {
                    border-bottom: 1px solid #1e293b;
                }

                .persons-table .datagrid-body-row:last-child {
                    border-bottom: none;
                }

                .persons-table .datagrid-body-row:hover {
                    background: linear-gradient(90deg, #f8fafc 0%, #ffffff 100%) !important;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
                }
                .dark .persons-table .datagrid-body-row:hover {
                    background: linear-gradient(90deg, #1e293b 0%, #0f172a 100%) !important;
                    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
                }

                /* ----- Cell Text ----- */
                .persons-table .cell-text {
                    color: #334155;
                    font-size: 0.8125rem;
                    line-height: 1.25rem;
                }
                .dark .persons-table .cell-text {
                    color: #cbd5e1;
                }

                .persons-table .cell-text-emphasis {
                    font-weight: 600;
                    color: #0f172a;
                }
                .dark .persons-table .cell-text-emphasis {
                    color: #f1f5f9;
                }

                /* ----- Person Name with avatar ----- */
                .persons-table .person-cell {
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                }

                .persons-table .person-name {
                    font-weight: 600;
                    color: #0f172a;
                    font-size: 0.8125rem;
                }
                .dark .persons-table .person-name {
                    color: #f1f5f9;
                }

                .persons-table .avatar-circle {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: 1.75rem;
                    height: 1.75rem;
                    border-radius: 50%;
                    font-size: 0.6rem;
                    font-weight: 700;
                    color: #fff;
                    background: linear-gradient(135deg, #6366f1, #8b5cf6);
                    flex-shrink: 0;
                    text-transform: uppercase;
                    letter-spacing: 0.025em;
                }

                /* ----- Email ----- */
                .persons-table .email-cell {
                    color: #2563eb;
                    font-size: 0.8125rem;
                    transition: color 0.15s ease;
                }
                .persons-table .email-cell:hover {
                    color: #1d4ed8;
                    text-decoration: underline;
                }
                .dark .persons-table .email-cell {
                    color: #60a5fa;
                }
                .dark .persons-table .email-cell:hover {
                    color: #93c5fd;
                }

                /* ----- Contact Number ----- */
                .persons-table .contact-cell {
                    font-variant-numeric: tabular-nums;
                    color: #334155;
                    font-size: 0.8125rem;
                }
                .dark .persons-table .contact-cell {
                    color: #cbd5e1;
                }

                /* ----- Role Badge ----- */
                .persons-table .role-badge {
                    display: inline-flex;
                    align-items: center;
                    padding: 0.125rem 0.5rem;
                    border-radius: 0.375rem;
                    font-size: 0.7rem;
                    font-weight: 500;
                    background: #f1f5f9;
                    color: #475569;
                    border: 1px solid #e2e8f0;
                }
                .dark .persons-table .role-badge {
                    background: #1e293b;
                    color: #94a3b8;
                    border-color: #334155;
                }

                /* ----- Status Badge ----- */
                .persons-table .status-badge {
                    display: inline-flex;
                    align-items: center;
                    padding: 0.125rem 0.625rem;
                    border-radius: 9999px;
                    font-size: 0.7rem;
                    font-weight: 600;
                    letter-spacing: 0.025em;
                    text-transform: capitalize;
                }

                .persons-table .status-active {
                    background: #dcfce7;
                    color: #166534;
                }
                .dark .persons-table .status-active {
                    background: rgba(22, 163, 74, 0.2);
                    color: #4ade80;
                }

                .persons-table .status-inactive {
                    background: #fee2e2;
                    color: #991b1b;
                }
                .dark .persons-table .status-inactive {
                    background: rgba(220, 38, 38, 0.2);
                    color: #f87171;
                }

                .persons-table .status-draft {
                    background: #fef9c3;
                    color: #854d0e;
                }
                .dark .persons-table .status-draft {
                    background: rgba(234, 179, 8, 0.2);
                    color: #facc15;
                }

                /* ----- Action Buttons ----- */
                .persons-table .actions-cell {
                    display: flex;
                    align-items: center;
                    justify-content: flex-end;
                    gap: 0.25rem;
                }

                .persons-table .action-btn {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: 2rem;
                    height: 2rem;
                    border-radius: 0.5rem;
                    transition: all 0.15s ease;
                    color: #64748b;
                    font-size: 1.15rem;
                    cursor: pointer;
                }
                .persons-table .action-btn:hover {
                    background: #e2e8f0;
                    color: #0f172a;
                    transform: translateY(-1px);
                }
                .dark .persons-table .action-btn:hover {
                    background: #334155;
                    color: #f1f5f9;
                }

                /* ----- Checkbox styling ----- */
                .persons-table .checkbox-cell {
                    display: flex;
                    align-items: center;
                    gap: 0.625rem;
                }

                .persons-table .record-id {
                    font-size: 0.75rem;
                    color: #94a3b8;
                    font-weight: 500;
                }
                .dark .persons-table .record-id {
                    color: #64748b;
                }

                /* ----- Mobile Card Enhancements ----- */
                .persons-table .mobile-card {
                    border-radius: 0.5rem;
                    margin-bottom: 0.5rem;
                    border: 1px solid #e2e8f0;
                    background: #fff;
                    transition: all 0.2s ease;
                }
                .dark .persons-table .mobile-card {
                    border-color: #1e293b;
                    background: #0f172a;
                }
                .persons-table .mobile-card:hover {
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
                }
                .dark .persons-table .mobile-card:hover {
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                }

                .persons-table .mobile-label {
                    font-size: 0.7rem;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    color: #64748b;
                }
                .dark .persons-table .mobile-label {
                    color: #64748b;
                }

                .persons-table .mobile-value {
                    font-weight: 500;
                    color: #0f172a;
                }
                .dark .persons-table .mobile-value {
                    color: #f1f5f9;
                }
            </style>
        @endPushOnce

        @pushOnce('scripts')
            <script
                type="text/x-template"
                id="v-persons-template"
            >
                <div class="persons-table">
                    <x-admin::datagrid
                        src="{{ route('admin.contacts.persons.index') }}"
                        ref="datagrid"
                    >

                        <template #body="{
                            isLoading,
                            available,
                            applied,
                            selectAll,
                            sort,
                            performAction
                        }">
                            <template v-if="isLoading">
                                <x-admin::shimmer.datagrid.table.body :isMultiRow="true" />
                            </template>

                            <template v-else>
                                <template v-if="available.records.length">
                                    <!-- ===== Desktop Rows ===== -->
                                    <div
                                        class="row grid items-center gap-2.5 border-b px-4 py-4 text-gray-600 transition-all hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-950 max-lg:hidden"
                                        :style="`grid-template-columns: repeat(${gridsCount}, minmax(0, 1fr))`"
                                        v-for="record in available.records"
                                    >
                                        <!-- Mass Actions -->
                                        <div v-if="available.massActions.length" class="flex select-none items-center gap-16">
                                            <input
                                                type="checkbox"
                                                :name="`mass_action_select_record_${record.id}`"
                                                :id="`mass_action_select_record_${record.id}`"
                                                :value="record.id"
                                                class="peer hidden"
                                                v-model="applied.massActions.indices"
                                            >

                                            <label
                                                class="icon-checkbox-outline peer-checked:icon-checkbox-select cursor-pointer rounded-md text-2xl text-gray-600 peer-checked:text-brandColor dark:text-gray-300"
                                                :for="`mass_action_select_record_${record.id}`"
                                            ></label>
                                        </div>

                                        <!-- Person ID -->
                                        <p>@{{ record.id }}</p>

                                        <!-- Person Name and Profile -->
                                        <div class="flex items-center gap-2.5">
                                            <span class="avatar-circle inline-flex items-center justify-center w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white text-xs font-bold uppercase">@{{ record.person_name ? record.person_name.charAt(0) : '?' }}</span>
                                            <span class="font-semibold text-gray-800 dark:text-gray-200 text-sm">@{{ record.person_name }}</span>
                                        </div>

                                        <!-- Email -->
                                        <p class="truncate">@{{ record.email }}</p>

                                        <!-- Contact Number -->
                                        <p>@{{ record.contact_numbers }}</p>

                                        <!-- Role -->
                                        <p>@{{ record.role }}</p>

                                        <!-- Student Assign -->
                                        <div class="flex items-center gap-2">
                                            <div v-if="counselors.length === 0" class="text-xs text-gray-500">
                                                Loading counselors...
                                            </div>
                                            <select
                                                v-else
                                                v-model="record.counselor_id"
                                                @change="assignCounselor(record)"
                                                class="rounded-md border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                                            >
                                                <option value="">@{{ record.counselor_name ? 'Change Counselor' : 'Select Counselor' }}</option>
                                                <option
                                                    v-for="counselor in counselors"
                                                    :key="counselor.id"
                                                    :value="counselor.id"
                                                >
                                                    @{{ counselor.name }}
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Actions - Now properly placed as the last column -->
                                        <div v-if="available.actions.length" class="flex justify-end actions-cell">
                                            <span
                                                class="cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-200 dark:hover:bg-gray-800"
                                                :class="action.icon"
                                                v-text="!action.icon ? action.title : ''"
                                                v-for="action in record.actions"
                                                @click="performAction(action)"
                                                :key="action.index"
                                            >
                                            </span>
                                        </div>
                                    </div>

                                    <!-- ===== Mobile Cards (hidden on desktop) ===== -->
                                    <div
                                        class="hidden border-b px-4 py-4 text-black dark:border-gray-800 dark:text-gray-300 max-lg:block"
                                        v-for="record in available.records"
                                    >
                                        <div class="mobile-card rounded-lg mb-2 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 hover:shadow-md transition-all">
                                            <!-- Header row: checkbox + actions -->
                                            <div class="mb-2 flex items-center justify-between">
                                                <div class="flex w-full items-center justify-between gap-2">
                                                    <p v-if="available.massActions.length">
                                                        <label :for="`mass_action_select_record_${record[available.meta.primary_column]}`">
                                                            <input
                                                                type="checkbox"
                                                                :name="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                                                :value="record[available.meta.primary_column]"
                                                                :id="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                                                class="peer hidden"
                                                                v-model="applied.massActions.indices"
                                                            >

                                                            <span class="icon-checkbox-outline peer-checked:icon-checkbox-select cursor-pointer rounded-md text-2xl text-gray-500 peer-checked:text-brandColor">
                                                            </span>
                                                        </label>
                                                    </p>

                                                    <!-- Actions for Mobile -->
                                                    <div
                                                        class="flex w-full items-center justify-end"
                                                        v-if="available.actions.length"
                                                    >
                                                        <span
                                                            class="dark:hover:bg-gray-80 cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-200"
                                                            :class="action.icon"
                                                            v-text="!action.icon ? action.title : ''"
                                                            v-for="action in record.actions"
                                                            @click="performAction(action)"
                                                            :key="action.index"
                                                        >
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Content -->
                                            <div class="grid gap-2">
                                                <template v-for="column in available.columns">
                                                    <div class="flex flex-wrap items-baseline gap-x-2">
                                                        <span class="text-slate-600 dark:text-gray-300" v-html="column.label + ':'"></span>
                                                        <span class="break-words font-medium text-slate-900 dark:text-white" v-html="record[column.index]"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <template v-else>
                                    <div class="row grid border-b px-4 py-8 text-center text-gray-500 dark:border-gray-800 dark:text-gray-400">
                                        <p class="text-base font-medium">@lang('admin::app.components.datagrid.table.no-records-available')</p>
                                    </div>
                                </template>
                            </template>
                        </template>
                    </x-admin::datagrid>
                </div>
            </script>

            <script type="module">
                app.component('v-persons', {
                    template: '#v-persons-template',

                    data() {
                        return {
                            counselors: @json($counselors ?? []),
                        };
                    },

                    mounted() {
                        console.log('Counselors from server:', this.counselors);
                    },

                    methods: {
                        async assignCounselor(record) {
                            try {
                                await this.$axios.post('{{ route('admin.contacts.persons.assign') }}', {
                                    student_id: record.id,
                                    counselor_id: record.counselor_id,
                                });

                                this.$emitter.emit('add-flash', {
                                    type: 'success',
                                    message: '{{ trans('admin::app.response.save-success-message') }}'
                                });
                            } catch (error) {
                                console.error('Error assigning counselor:', error);
                                this.$emitter.emit('add-flash', {
                                    type: 'error',
                                    message: '{{ trans('admin::app.response.error') }}'
                                });

                                // Reload the datagrid to revert the change
                                this.$refs.datagrid.get();
                            }
                        },
                    },

                    computed: {
                        gridsCount() {
                            let count = this.$refs.datagrid.available.columns.length;

                            if (this.$refs.datagrid.available.actions.length) {
                                ++count;
                            }

                            if (this.$refs.datagrid.available.massActions.length) {
                                ++count;
                            }

                            return count;
                        },
                    },
                });
            </script>
        @endPushOnce

        {!! view_render_event('admin.persons.index.datagrid.after') !!}
    </div>
</x-admin::layouts>