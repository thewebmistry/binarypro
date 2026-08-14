<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\BinaryTreeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenealogyExplorerController extends Controller
{
    public function __construct(
        protected BinaryTreeService $binaryTreeService
    ) {}

    public function index(Request $request): View
    {
        $rootCode = $request->query('root');
        $rootMember = null;

        if ($rootCode) {
            $rootMember = Member::where('member_code', $rootCode)
                ->orWhereHas('user', fn($q) => $q->where('username', $rootCode))
                ->first();
        }

        if (!$rootMember) {
            // Default to corporate root (member with lowest tree depth or first member)
            $rootMember = Member::whereNull('placement_parent_id')->first() ?? Member::first();
        }

        $treeData = $rootMember ? $this->binaryTreeService->getTreeData($rootMember, 4) : null;

        return view('admin.genealogy.index', compact('rootMember', 'treeData', 'rootCode'));
    }
}
