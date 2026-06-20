<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\Chain;
use App\Models\ChainNode;
use App\Services\RolePermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChainNodeController extends Controller
{
    public function store(Request $request, Chain $chain, RolePermissionService $permissions): RedirectResponse
    {
        $permissions->ensureCanRunOperationalActions($request->user());
        $this->authorizeChain($request, $chain);

        $validated = $request->validate([
            'access_point_id' => ['required', 'integer'],
        ]);

        $accessPoint = AccessPoint::findOrFail($validated['access_point_id']);

        abort_unless(
            $accessPoint->account_id === $request->user()->account_id
            && $accessPoint->site_id === $chain->site_id
            && $accessPoint->confirmed,
            403
        );

        $alreadyInChain = ChainNode::where('chain_id', $chain->id)
            ->where('access_point_id', $accessPoint->id)
            ->exists();

        if ($alreadyInChain) {
            return back()->with('error', 'This AP is already in this chain.');
        }

        ChainNode::create([
            'account_id' => $request->user()->account_id,
            'site_id' => $chain->site_id,
            'chain_id' => $chain->id,
            'access_point_id' => $accessPoint->id,
            'position' => ((int) $chain->nodes()->max('position')) + 1,
            'parent_node_id' => null,
        ]);

        return back()->with('success', 'AP added to chain successfully.');
    }

    public function destroy(Request $request, Chain $chain, ChainNode $chainNode, RolePermissionService $permissions): RedirectResponse
    {
        $permissions->ensureCanRunOperationalActions($request->user());
        $this->authorizeChain($request, $chain);

        abort_unless(
            $chainNode->chain_id === $chain->id
            && $chainNode->account_id === $request->user()->account_id,
            403
        );

        $chainNode->delete();

        $chain->nodes()
            ->orderBy('position')
            ->get()
            ->values()
            ->each(function (ChainNode $node, int $index) {
                $node->update(['position' => $index + 1]);
            });

        return back()->with('success', 'AP removed from chain successfully.');
    }

    private function authorizeChain(Request $request, Chain $chain): void
    {
        abort_unless($chain->account_id === $request->user()->account_id, 403);
    }
}
