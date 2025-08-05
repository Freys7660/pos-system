<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;



class AdminController extends Controller
{
 public function main(){
    return view('admin.body.main');
 }

 public function cells(){
    return view('admin.body.calls');
 }

 public function case(){
    return view('admin.body.case');
 }

  public function compaign(){
    return view('admin.body.compaign');
 }

  public function documents(){
    return view('admin.body.documents');
 }

  public function forecast(){
    return view('admin.body.forecast');
 }

  public function invoice(){
    return view('admin.body.invoice');
 }

  public function meeting(){
    return view('admin.body.meeting');
 }

  public function pricebook(){
    return view('admin.body.pricebook');
 }

  public function products(){
    return view('admin.body.products');
 }

  public function projects(){
    return view('admin.body.projects');
 }

  public function purchaseorder(){
    return view('admin.body.purchaseorder');
 }

  public function quotes(){
    return view('admin.body.quotes');
 }

  public function sales(){
    return view('admin.body.sales');
 }

  public function services(){
    return view('admin.body.services');
 }

  public function social(){
    return view('admin.body.social');
 }

  public function solutions(){
    return view('admin.body.solutions');
 }

  public function task(){
    return view('admin.body.task');
 }

  public function vendors(){
    return view('admin.body.vendors');
 }

  public function visits(){
    return view('admin.body.visits');
 }

  public function salesinbox(){
    return view('admin.body.salesinbox');
 }

   public function salesorder(){
    return view('admin.body.salesorder');
 }


    public function index()
    {
        $tasks = Task::all();
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_title' => 'required|string',
            'assignee' => 'required|string',
            'due_date' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'status' => 'required|in:To Do,In Progress,Done',
            'description' => 'nullable|string',
        ]);

        $task = Task::create($validated);
        return response()->json($task, 201);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task_title' => 'required|string',
            'assignee' => 'required|string',
            'due_date' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'status' => 'required|in:To Do,In Progress,Done',
            'description' => 'nullable|string',
        ]);

        $task->update($validated);
        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }
}

