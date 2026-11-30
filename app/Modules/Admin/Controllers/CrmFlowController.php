<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\Flow;
use App\Modules\Crm\Models\FlowRun;

class CrmFlowController extends Controller
{
    public function index()
    {
        $flows = Flow::withCount('runs')->get();

        $pendingApprovals = FlowRun::with(['flow', 'customer'])
            ->where('status', 'pending_approval')
            ->latest()
            ->get();

        $recentRuns = FlowRun::with(['flow', 'customer', 'approver'])
            ->where('status', '!=', 'pending_approval')
            ->latest()
            ->paginate(15);

        return view('admin.crm.flows.index', compact('flows', 'pendingApprovals', 'recentRuns'));
    }

    public function approve(int $id)
    {
        return $this->review($id, 'approved', 'Persetujuan kampanye dicatat.');
    }

    public function reject(int $id)
    {
        return $this->review($id, 'rejected', 'Kampanye ditolak.');
    }

    private function review(int $id, string $status, string $message)
    {
        $run = FlowRun::findOrFail($id);
        $updated = FlowRun::whereKey($run->id)->where('status', 'pending_approval')->update([
            'status' => $status,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return $updated
            ? back()->with('success', $message)
            : back()->with('info', 'Kampanye ini sudah ditinjau.');
    }
}
