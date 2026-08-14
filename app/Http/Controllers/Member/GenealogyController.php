<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\BinaryTreeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenealogyController extends Controller
{
    public function __construct(
        protected BinaryTreeService $binaryTreeService
    ) {}

    public function binaryTree(Request $request): View
    {
        $currentMember = $request->user()->member;
        $rootCode = $request->query('root');

        $rootMember = $currentMember;
        if ($rootCode) {
            // Check that requested root is in downline (or user is admin)
            $target = Member::where('member_code', $rootCode)
                ->orWhereHas('user', fn($q) => $q->where('username', $rootCode))
                ->first();

            if ($target) {
                // Ensure downline or self
                if ($request->user()->isAdmin() || $target->id === $currentMember->id) {
                    $rootMember = $target;
                } else {
                    $isDownline = \App\Models\GenealogyClosure::where('ancestor_id', $currentMember->id)
                        ->where('descendant_id', $target->id)
                        ->exists();

                    if ($isDownline) {
                        $rootMember = $target;
                    }
                }
            }
        }

        $treeData = $this->binaryTreeService->getTreeData($rootMember, 4);

        return view('member.genealogy.binary', compact('currentMember', 'rootMember', 'treeData'));
    }

    public function getBinaryNodeApi(Request $request, string $memberCode): JsonResponse
    {
        $member = Member::where('member_code', $memberCode)->firstOrFail();
        $treeData = $this->binaryTreeService->getTreeData($member, 3);
        return response()->json($treeData);
    }

    public function sponsorTree(Request $request): View
    {
        $member = $request->user()->member;
        $directReferrals = $member->sponsoredMembers()
            ->with(['user', 'package', 'rank', 'binaryPosition'])
            ->paginate(15);

        return view('member.genealogy.sponsor', compact('member', 'directReferrals'));
    }

    public function downlineList(Request $request): View
    {
        $member = $request->user()->member;
        $side = $request->query('side'); // left or right

        $query = \App\Models\GenealogyClosure::where('ancestor_id', $member->id)
            ->where('tree_type', 'binary')
            ->with(['descendant.user', 'descendant.package', 'descendant.rank', 'descendant.binaryPosition']);

        if ($side && in_array($side, ['left', 'right'])) {
            $query->where('side', $side);
        }

        $closures = $query->paginate(20);

        return view('member.genealogy.downline', compact('member', 'closures', 'side'));
    }
}
