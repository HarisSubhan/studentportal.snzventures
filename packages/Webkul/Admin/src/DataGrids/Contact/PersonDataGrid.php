<?php

namespace Webkul\Admin\DataGrids\Contact;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class PersonDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        // Fetch all users from student_portal database
        $queryBuilder = DB::connection('student_portal')->table('portal_users')
            ->addSelect(
                'portal_users.id',
                'portal_users.name as person_name',
                'portal_users.email',
                'portal_users.phone as contact_numbers',
                'portal_users.role',
                'portal_users.counselor_id',
                'counselors.name as counselor_name',
                'portal_users.created_at'
            )
            ->where('portal_users.role', 'student')
            ->leftJoin('portal_users as counselors', 'counselors.id', '=', 'portal_users.counselor_id');

        $this->addFilter('id', 'portal_users.id');
        $this->addFilter('person_name', 'portal_users.name');
        $this->addFilter('email', 'portal_users.email');
        $this->addFilter('role', 'portal_users.role');

        return $queryBuilder;
    }

    /**
     * Add columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('admin::app.contacts.persons.index.datagrid.id'),
            'type' => 'integer',
            'filterable' => true,
            'sortable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index' => 'person_name',
            'label' => trans('admin::app.contacts.persons.index.datagrid.name'),
            'type' => 'string',
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index' => 'email',
            'label' => trans('admin::app.contacts.persons.index.datagrid.emails'),
            'type' => 'string',
            'sortable' => false,
            'filterable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index' => 'contact_numbers',
            'label' => trans('admin::app.contacts.persons.index.datagrid.contact-numbers'),
            'type' => 'string',
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index' => 'role',
            'label' => trans('admin::app.contacts.persons.index.datagrid.role'),
            'type' => 'string',
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index' => 'counselor_name',
            'label' => trans('admin::app.contacts.persons.index.datagrid.student-assign'),
            'type' => 'string',
            'sortable' => false,
            'filterable' => false,
            'searchable' => false,
        ]);
    }

    /**
     * Prepare actions.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('contacts.persons.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('admin::app.contacts.persons.index.datagrid.delete'),
                'method' => 'DELETE',
                'url' => function ($row) {
                    return route('admin.contacts.persons.delete', $row->id);
                },
            ]);
        }
    }

    /**
     * Prepare mass actions.
     */
    public function prepareMassActions(): void
    {
        // Note: Mass delete action is not available because data is fetched from external student_portal database
        // and there's no local Person model to delete
    }
}
