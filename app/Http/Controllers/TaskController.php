<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    
   public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255'
    ]);

    $task = new Task();
    $task->title = e($validated['title']); // escape untuk cegah XSS
    $task->save();

    return redirect()->back()->with('success', 'Task berhasil ditambahkan');
}
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all()); 
        return redirect()->route('tasks.index');
    }

    
    public function destroy($id)
    {
        $task = Task::find($id);
        if ($task) {
            $task->delete();
        }
        return redirect()->route('tasks.index');
    }

    
    public function toggle(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->is_done = !$task->is_done;
        $task->save();
        return redirect()->route('tasks.index');
    }

   
    public function search(Request $request)
{
    $keyword = $request->input('keyword');

    $tasks = Task::where('title', 'like', '%' . $keyword . '%')
                ->orderBy('created_at', 'desc')
                ->get();

    return view('tasks.index', compact('tasks'));
}
}
