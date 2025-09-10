<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DBViewerController extends Controller
{
    public function index()
    {
        // List all tables using native SQL (for MySQL)
        $tables = DB::select('SHOW TABLES');
        $tables = array_map('current', $tables); // Extract table names from objects
        return view('admin.db.index', compact('tables'));
    }

    public function show($table)
    {
        // Validate the table name
        if (!Schema::hasTable($table)) {
            abort(404);
        }
        $rows = DB::table($table)->paginate(50);
        $columns = Schema::getColumnListing($table);
        return view('admin.db.show', compact('rows', 'table', 'columns'));
    }
}