<?php

return [

    /*
    |--------------------------------------------------------------------------
    | DataTables Search Config
    |--------------------------------------------------------------------------
    */
    'search' => [
        'smart' => true,
        'multi_term' => true,
        'case_insensitive' => true,
        'use_wildcards' => false,
        'starts_with' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | DataTables Index Column
    |--------------------------------------------------------------------------
    */
    'index_column' => 'id',

    /*
    |--------------------------------------------------------------------------
    | DataTables Engines
    |--------------------------------------------------------------------------
    */
    'engines' => [
        'eloquent' => \Yajra\DataTables\EloquentDataTable::class,
        'query' => \Yajra\DataTables\QueryDataTable::class,
        'collection' => \Yajra\DataTables\CollectionDataTable::class,
        'resource' => \Yajra\DataTables\ApiResourceDataTable::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | DataTables Builders
    |--------------------------------------------------------------------------
    */
    'builders' => [
        // \Illuminate\Database\Eloquent\Builder::class => 'eloquent',
        // \Illuminate\Database\Query\Builder::class => 'query',
        // \Illuminate\Support\Collection::class => 'collection',
        // \Illuminate\Http\Resources\Json\JsonResource::class => 'resource',
    ],

    /*
    |--------------------------------------------------------------------------
    | DataTables Nulls Last Sql Server
    |--------------------------------------------------------------------------
    */
    'nulls_last_sql' => '%s IS NULL, %s %s',

    /*
    |--------------------------------------------------------------------------
    | DataTables Error Handling
    |--------------------------------------------------------------------------
    | Whether to throw or suppress exceptions during ajax processing.
    | Keep this true in local/dev so real query errors surface instead of
    | failing silently with a confusing "DataTables warning" in the browser.
    */
    'error' => env('DATATABLES_ERROR_MODE', null), // null = throw, 'throw' or a callback

    /*
    |--------------------------------------------------------------------------
    | DataTables Columns Config
    |--------------------------------------------------------------------------
    */
    'columns' => [
        'excess' => ['rn', 'row_num'],
        'escape' => '*',
        'raw' => ['action', 'actions'],
        'blacklist' => ['password', 'remember_token'],
        'whitelist' => '*',
    ],

    /*
    |--------------------------------------------------------------------------
    | DataTables Json Response
    |--------------------------------------------------------------------------
    */
    'json' => [
        'header' => [],
        'options' => 0,
    ],
];
