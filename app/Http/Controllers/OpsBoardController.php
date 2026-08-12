<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Operation;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OpsBoardController extends Controller
{
    // Display the Ops Board page
    public function index()
    {
        $operations = Operation::orderBy('deadline', 'asc')->get();

        // Calculate statistics
        $now = Carbon::now();

        $stats = [
            'total' => $operations->count(),
            'todo' => $operations->where('status', 'To Do')->count(),
            'in_progress' => $operations->where('status', 'In Progress')->count(),
            'done' => $operations->where('status', 'Done')->count(),
            'failed' => $operations->where('status', 'Failed')->count(),
            'critical' => $operations->where('threat', 'Critical')->count(),
            'medium' => $operations->where('threat', 'Medium')->count(),
            'low' => $operations->where('threat', 'Low')->count(),
            'overdue' => Operation::where('deadline', '<', $now)
                        ->whereNotIn('status', ['Done', 'Failed'])
                        ->count(),
            'due_today' => Operation::whereDate('deadline', $now->toDateString())
                       ->whereNotIn('status', ['Done', 'Failed'])
                       ->count(),
            'due_this_week' => Operation::whereBetween('deadline', [$now, $now->copy()->addDays(7)])
                           ->whereNotIn('status', ['Done', 'Failed'])
                           ->count(),
            'completion_rate' => $operations->count() > 0
                ? round(($operations->where('status', 'Done')->count() / $operations->count()) * 100, 1)
                : 0,
        ];

        return view('opsboard', compact('operations', 'stats'));
    }

    // Store new operation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'objective' => 'nullable|string',
            'roles' => 'nullable|string',
            'deadline' => 'nullable|date',
            'threat' => 'nullable|in:Low,Medium,Critical',
            'status' => 'nullable|in:To Do,In Progress,Done,Failed',
            'notes' => 'nullable|string',
        ]);

        // Convert comma-separated roles string to array for JSON storage
        if (!empty($validated['roles'])) {
            $rolesArray = array_filter(
                array_map('trim', explode(',', $validated['roles'])),
                function($role) {
                    return !empty($role);
                }
            );
            $validated['roles'] = $rolesArray;
        } else {
            $validated['roles'] = [];
        }

        $operation = Operation::create($validated);

        Activity::record('ops.created', 'deployed operation “'.$operation->name.'”');

        return redirect()->route('ops-board')
            ->with('success', 'New mission deployed successfully.');
    }



// In OpsBoardController.php, update the destroy method:
public function destroy(Operation $operation)  // Use route model binding
{
    try {
        $operation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mission deleted successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete mission: ' . $e->getMessage()
        ], 500);
    }
}
    public function details(Operation $operation)
    {
        return response()->json([
            'id' => $operation->id,
            'name' => $operation->name,
            'status' => $operation->status,
            'threat' => $operation->threat,
            'objective' => $operation->objective
        ]);
    }




    // Update status via drag-drop (AJAX)
    public function updateStatus(Request $request, $id)
    {
        $operation = Operation::findOrFail($id);
        $operation->status = $request->status;
        $operation->save();

        Activity::record('ops.moved', 'moved “'.$operation->name.'” to '.$operation->status);

        return response()->json(['success' => true]);
    }

    // Get stats for AJAX updates
    public function getStats()
    {
        $operations = Operation::all();
        $now = Carbon::now();
        $today = $now->toDateString();
        $nextWeek = $now->copy()->addDays(7);

        $stats = [
            'total' => $operations->count(),
            'todo' => $operations->where('status', 'To Do')->count(),
            'in_progress' => $operations->where('status', 'In Progress')->count(),
            'done' => $operations->where('status', 'Done')->count(),
            'failed' => $operations->where('status', 'Failed')->count(),
            'critical' => $operations->where('threat', 'Critical')->count(),
            'medium' => $operations->where('threat', 'Medium')->count(),
            'low' => $operations->where('threat', 'Low')->count(),
            'overdue' => $operations->filter(function($operation) use ($now) {
                return $operation->deadline &&
                       $operation->deadline < $now &&
                       !in_array($operation->status, ['Done', 'Failed']);
            })->count(),
            'due_today' => $operations->filter(function($operation) use ($today) {
                return $operation->deadline &&
                       $operation->deadline->toDateString() === $today &&
                       !in_array($operation->status, ['Done', 'Failed']);
            })->count(),
            'due_this_week' => $operations->filter(function($operation) use ($now, $nextWeek) {
                return $operation->deadline &&
                       $operation->deadline >= $now &&
                       $operation->deadline <= $nextWeek &&
                       !in_array($operation->status, ['Done', 'Failed']);
            })->count(),
            'completion_rate' => $operations->count() > 0
                ? round(($operations->where('status', 'Done')->count() / $operations->count()) * 100, 1)
                : 0,
        ];

        return response()->json($stats);
    }
}
