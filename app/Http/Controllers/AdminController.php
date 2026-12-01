<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Status;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
    $reports = Report::with(['user', 'status'])->get();
    $statuses = Status::all();

    return view('admin.index', compact('reports', 'statuses'));
    }
    public function updateStatus(Request $request, Report $report)
{

    if ($report->status->name !== 'Новая') {
        abort(403, 'Можно изменять только новые заявления');
    }

    $request->validate([
        'status_id' => 'required|exists:statuses,id',
    ]);

    $status = Status::findOrFail($request->status_id);

    if (!in_array($status->name, ['Подтверждено', 'Отклонено'])) {
        abort(403);
    }
    $report->update([
        'status_id' => $status->id,
    ]);

    return redirect()->back();
}
}
