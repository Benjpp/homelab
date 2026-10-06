<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MonitoringController extends Controller
{
    public function getActiveUsrsDatatable(){
        $query = Session::whereNotNull('user_id');

        return DataTables::of($query)
            ->addColumn("user_name", function ($m) {
                return User::find($m->user_id)->first()->name;
            })
            ->make(true);
    }
}
